<?php

namespace App\Traits;

use Illuminate\Support\Facades\Hash;

trait BcryptTrait
{


    public function encryptData($dataToEncrypt)
    {
        return bcrypt($dataToEncrypt, ['rounds' => ENV('BCRYPT_ROUNDS', 10)]);

    }//end encryptData()


    public function checkIfRehashNeeded($password, $userId, $service)
    {
        $rehashIsNeeded = Hash::needsRehash($password,  ['rounds' => ENV('BCRYPT_ROUNDS', 10)]);
        if ($rehashIsNeeded) {
            $newPasswordHash = ['password' => $this->encryptData($password)];
            $service->updateInstance($userId, $newPasswordHash);
        }

    }//end checkIfRehashNeeded()


}
