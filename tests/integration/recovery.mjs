// Isolated synthetic integration test. Never replace the running database or its files.
import assert from "node:assert/strict"
import { fileURLToPath } from "node:url"
import { spawnSync } from "node:child_process"
import {
  createCipheriv,
  createDecipheriv,
  randomBytes,
  randomUUID,
} from "node:crypto"

const cwd = fileURLToPath(new URL("../../services/api/", import.meta.url))
const host = process.env.PGHOST || "127.0.0.1"
const databaseName = process.env.PGDATABASE
if (
  process.env.ALLOW_ISOLATED_TESTS !== "true" ||
  !["localhost", "127.0.0.1"].includes(host) ||
  databaseName !== "swastholink_test" ||
  !process.env.PGUSER ||
  process.env.PGSERVICE ||
  process.env.PGSERVICEFILE ||
  process.env.PGHOSTADDR
) {
  throw new Error(
    "Recovery requires an explicitly isolated local swastholink_test database; set PGUSER, PGDATABASE and ALLOW_ISOLATED_TESTS"
  )
}
function execute(command, args, input) {
  const result = spawnSync(command, args, {
    cwd,
    input,
    env: { ...process.env, PGHOST: host, PGDATABASE: databaseName },
    maxBuffer: 64 * 1024 * 1024,
    timeout: 60000,
  })
  if (result.error) throw result.error
  if (result.status !== 0)
    throw new Error(command + " failed, exit " + result.status)
  return result.stdout
}
const id = randomUUID()
const restoreDB = "rehearsal_" + id.replaceAll("-", "")
const pg = (argv, input) => execute(argv[0], argv.slice(1), input)
const app = String.raw`
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (!app()->environment('local','testing') || !filter_var(env('ALLOW_ISOLATED_TESTS', false), FILTER_VALIDATE_BOOLEAN) || config('database.default') !== 'pgsql' || config('database.connections.pgsql.url') || !in_array(Illuminate\Support\Facades\DB::connection()->getConfig('host'), ['localhost','127.0.0.1'], true) || Illuminate\Support\Facades\DB::connection()->getDatabaseName() !== 'swastholink_test' || config('filesystems.documents') !== 'local') exit(2);
$store = new App\Integrations\Storage\DocumentStorage;
`
const php = (code, input) =>
  execute("php", ["-r", app + code, id, restoreDB], input)
const sample = "%PDF-1.4\nsynthetic " + id + "\n%%EOF"
php("$store->write($argv[1], stream_get_contents(STDIN));", sample)
const bytes = php("echo $store->read($argv[1]);")
assert.equal(bytes.toString(), sample)

// Encrypt independent in-memory snapshots. Production keys and retention need an operator.
function snapshot(bytes) {
  const key = randomBytes(32)
  const iv = randomBytes(12)
  const cipher = createCipheriv("aes-256-gcm", key, iv)
  const encrypted = Buffer.concat([cipher.update(bytes), cipher.final()])
  const tag = cipher.getAuthTag()
  return () => {
    const decipher = createDecipheriv("aes-256-gcm", key, iv)
    decipher.setAuthTag(tag)
    return Buffer.concat([decipher.update(encrypted), decipher.final()])
  }
}

const evidenceCount = (database) =>
  pg([
    "psql",
    "-XAt",
    "-d",
    database,
    "-c",
    "SELECT count(*) FROM audit_events",
  ])
    .toString()
    .trim()
const before = evidenceCount(databaseName)
assert.ok(Number(before) > 0, "Run the synthetic account test before recovery")
const database = snapshot(
  pg(["pg_dump", "-Fc", "--no-owner", "--no-privileges", databaseName])
)
const document = snapshot(bytes)
const start = performance.now()
pg(["createdb", restoreDB])
try {
  pg(
    [
      "pg_restore",
      "--exit-on-error",
      "--no-owner",
      "--no-privileges",
      "-d",
      restoreDB,
    ],
    database()
  )
  pg([
    "psql",
    "-X",
    "-v",
    "ON_ERROR_STOP=1",
    "-d",
    restoreDB,
    "-c",
    "GRANT SELECT ON private_object_writes, audit_events TO swastholink_runtime",
  ])
  assert.equal(evidenceCount(restoreDB), before)
  const grants = pg([
    "psql",
    "-XAt",
    "-d",
    restoreDB,
    "-c",
    "SELECT has_table_privilege('swastholink_runtime','audit_events','UPDATE,DELETE,TRUNCATE')",
  ])
  assert.equal(grants.toString().trim(), "f")
  const recovered = php(
    String.raw`
    config(["database.connections.pgsql.database" => $argv[2]]);
    Illuminate\Support\Facades\DB::purge("pgsql");
    $row=Illuminate\Support\Facades\DB::table("private_object_writes")->where("id",$argv[1])->whereNotNull("finalized_at")->firstOrFail();
    $root="/tmp/".$argv[2];
    config(["filesystems.disks.local.root" => $root]);
    $fs=Illuminate\Support\Facades\Storage::disk("local");
    try {
      $fs->put($row->object_key,stream_get_contents(STDIN));
      echo $store->read($argv[1]);
    } finally {
      $fs->delete($row->object_key);
      rmdir($root."/versions");
      rmdir($root);
    }
  `,
    document()
  )
  assert.equal(recovered.toString(), sample)
  console.log(
    "Database and private object restored into isolation in " +
      Math.ceil(performance.now() - start) +
      " ms"
  )
} finally {
  pg(["dropdb", restoreDB])
}
