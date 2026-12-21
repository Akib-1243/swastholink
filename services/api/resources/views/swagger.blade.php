<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SwasthoLink API documentation</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5.36.0/swagger-ui.css"
          integrity="sha384-z/AtSaOHGn5MJ5auAHXUypohywlIWLBZo1jeGmhdpVIbCnFhxAH92cwdV41oyINc"
          crossorigin="anonymous">
</head>
<body>
    <div id="swagger-ui"
         data-spec-url="{{ route($specRoute, [], false) }}"
         data-allow-requests="{{ $allowRequests ? 'true' : 'false' }}"></div>
    <script src="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5.36.0/swagger-ui-bundle.js"
            integrity="sha384-fUpRgC19yPykTqzdrUbdAg8NTiu16NEKf9U12J+IJWCg8/1mEI8f2+PEIz60Wyd+"
            crossorigin="anonymous"></script>
    <script>
        const swagger = document.getElementById('swagger-ui');
        SwaggerUIBundle({
            dom_id: '#swagger-ui',
            url: swagger.dataset.specUrl,
            docExpansion: 'none',
            filter: true,
            deepLinking: true,
            supportedSubmitMethods: swagger.dataset.allowRequests === 'true' ? ['get'] : [],
            validatorUrl: null,
        });
    </script>
</body>
</html>
