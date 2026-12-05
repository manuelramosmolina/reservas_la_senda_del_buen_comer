<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\HtmlString;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Contraseña segura (registro y cambio de contraseña): mínimo 8 caracteres,
        // con mayúsculas, minúsculas, números y algún símbolo
        Password::defaults(fn () => Password::min(8)->mixedCase()->numbers()->symbols());

        // Email para confirmar el correo al registrarse, en español y con el estilo de los emails de reservas
        VerifyEmail::toMailUsing(function (object $usuario, string $url) {
            return (new MailMessage)
                ->subject(__('Confirma tu correo').' · '.config('restaurante.nombre'))
                ->greeting(__('Hola, :nombre:', ['nombre' => $usuario->nombrePila()]))
                ->line(__('Gracias por crear tu cuenta en el :restaurante. Para poder reservar mesa, confirma que este correo es tuyo:', ['restaurante' => config('restaurante.nombre_completo')]))
                ->action(__('Confirmar mi correo'), $url)
                ->line(__('El enlace caduca en :minutos minutos. Si no has creado tú esta cuenta, puedes ignorar este mensaje.', ['minutos' => config('auth.verification.expire', 60)]))
                ->salutation(new HtmlString(e(__('Un saludo,')).'<br>'.e(config('restaurante.nombre_completo'))));
        });
    }
}
