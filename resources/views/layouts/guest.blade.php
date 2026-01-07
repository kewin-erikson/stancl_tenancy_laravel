<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>
            /* Estilos de emergencia para que se vea centrado sin Tailwind */
            body { background-color: #f8f9fa; }
            .auth-container {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
            }
            .auth-card {
                background: white;
                padding: 2rem;
                border-radius: 0.5rem;
                box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
                width: 100%;
                max-width: 400px;
            }
            /* Fix para los inputs de Breeze que no tienen clases de bootstrap */
            input {
                width: 100%;
                padding: 0.375rem 0.75rem;
                border: 1px solid #dee2e6;
                border-radius: 0.375rem;
                margin-bottom: 1rem;
            }
        </style>
    </head>
    <body>
        <div class="auth-container">
            <div>
                <a href="/" style="font-weight: bold; text-decoration: none; color: #333; font-size: 24px;">
                    GESTOR
                </a>
            </div>

            <div class="auth-card">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>