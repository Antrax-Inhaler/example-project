<?php
/**
 * Created by Cyberma s.r.o.
 * User: Roltaire Solis
 * Date: 04.04.2023
 */

 namespace App\Modules\Contact\Services;

use App\Mail\GeneralInquiry;
use App\Modules\User\Contracts\Repositories\IUserRepository;
use Cyberma\LayerFrame\Exceptions\CodeException;
use Illuminate\Support\Facades\Mail;

 class ContactService
 {
    private IUserRepository $userRepository;

    public function __construct(IUserRepository $userRepository) 
    {
        $this->userRepository = $userRepository;
    }

    public function sendContactUsEmail(array $contactInput)
    {
        // Get admin user
        $adminUser = $this->userRepository->getByUsername('admin');

        if (!$adminUser) {
            throw new CodeException(_('Admin user does not exist.'), 'cntc002');
        }

        $message = (new GeneralInquiry($contactInput))->onQueue('emails');

        Mail::to($adminUser->email)->queue($message);
    }
 }
