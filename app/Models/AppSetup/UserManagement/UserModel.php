<?php

namespace App\Models\AppSetup\UserManagement;

use CodeIgniter\Model;
use CodeIgniter\Shield\Models\UserModel as ShieldUserModel;

class UserModel extends Model
{
    protected function initialize(): void
    {
        parent::initialize();
    }

    public function getActiveUsers()
    {
        return $this->where('active', 1)->findAll();
    }
}
