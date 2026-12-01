<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AssignExistingOwners extends Migration
{
    public function up()
    {
        $groups = $this->db->table('auth_groups_users')
            ->select('user_id')
            ->where('group', 'user')
            ->get()
            ->getResultArray();

        foreach ($groups as $membership) {
            $alreadyOwner = $this->db->table('auth_groups_users')
                ->where('user_id', $membership['user_id'])
                ->where('group', 'owner')
                ->countAllResults() > 0;

            if (! $alreadyOwner) {
                $this->db->table('auth_groups_users')->insert([
                    'user_id' => $membership['user_id'],
                    'group' => 'owner',
                ]);
            }
        }
    }

    public function down()
    {
        $owners = $this->db->table('auth_groups_users')
            ->select('user_id')
            ->where('group', 'owner')
            ->get()
            ->getResultArray();

        foreach ($owners as $membership) {
            $hasDefaultUserGroup = $this->db->table('auth_groups_users')
                ->where('user_id', $membership['user_id'])
                ->where('group', 'user')
                ->countAllResults() > 0;

            if ($hasDefaultUserGroup) {
                $this->db->table('auth_groups_users')
                    ->where('user_id', $membership['user_id'])
                    ->where('group', 'owner')
                    ->delete();
            }
        }
    }
}
