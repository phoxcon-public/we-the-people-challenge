<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Reset Password')]
class ResetPassword extends Component
{
    public string $step = 'checkEmail';
    public string $email, $new_password, $confirm_password = '';
    public array $otp = [];
    public string $message = 'Restore Your Sovereignty';

    public function sendOtp()
    {
        $this->validate([
            'email' => 'required|email|exists:users',
        ], [
            'email.exists' => 'User not found with this email address',
        ]);
        $otp = rand(1000, 9999);
        session()->put('otp', $otp);
        Mail::send('emails.otp', ['otp' => $otp], function ($message) {
            $message->to($this->email)->subject('Your OTP Code');
        });
        $this->message = 'Enter the 4-digit code sent to your email';
        $this->step = 'verifyOTP';
    }

    public function verifyOTP()
    {
        $this->validate([
            'otp' => 'required|array|min:4|max:4',
        ]);
        $otp = $this->otp[1] . $this->otp[2] . $this->otp[3] . $this->otp[4];

        if ($otp != session('otp')) {
            $this->addError('otp', 'Invalid OTP');
            return;
        }
        $this->message = 'Set your new password';

        $this->step = 'resetPassword';
    }

    public function resetPassword()
    {
        $this->validate([
            'new_password' => 'required|min:8',
            'confirm_password' => 'required|same:new_password',
        ]);

        $user = User::where('email', $this->email)->first();
        $user->password = bcrypt($this->new_password);
        $user->save();

        session()->forget('otp');
        $this->message = 'Password reset successfully';
        $this->step = 'success';
    }

    public function render()
    {
        return view('livewire.reset-password');
    }
}
