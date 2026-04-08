<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminUserModel extends Model
{
    protected $table      = 'admin_users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = ['username', 'email', 'password'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Find a user by username or email for login.
     */
    public function findByUsernameOrEmail(string $identifier): ?array
    {
        return $this->groupStart()
                    ->where('username', $identifier)
                    ->orWhere('email', $identifier)
                    ->groupEnd()
                    ->first();
    }
}
