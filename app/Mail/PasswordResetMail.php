<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class PasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public $nombre;
    public $apellido;
    public $correo;
    public $token;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($usuario, $token)
    {
        $this->nombre = $usuario->nombre;
        $this->apellido = $usuario->apellido;
        $this->correo = $usuario->correo;
        $this->token = $token;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Restablecimiento de Contraseña')
                    ->view('emails.password_reset')
                    ->with([
                        'nombre' => $this->nombre,
                        'apellido' => $this->apellido,
                        'correo' => $this->correo,
                        'token' => $this->token,
                        'resetUrl' => url('/password/reset/' . $this->token),
                    ]);
    }
}
