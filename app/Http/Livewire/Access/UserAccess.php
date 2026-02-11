<?php

namespace App\Http\Livewire\Access;

use Livewire\Component;
use App\Models\Access as ACC;

use App\Http\Controllers\GeneralController as GC;
use App\Http\Controllers\AuditController as AC;
use App\Models\User;

class UserAccess extends Component
{
    public $access = array(), $db_access, $temp_acc = array(), $userID = '', $userFullName = '', $userAction = '';
    public $modules_list;

    /**
     * Initializes the temporary access variable with the current access value.
     */
    public function chk_box()
    {
        $this->temp_acc = $this->access;
    }

    /**
     * Mount the function and initialize the necessary variables.
     *
     * @param mixed $id The ID parameter for the function (default: null).
     * @param mixed $name The name parameter for the function (default: null).
     * @param mixed $action The action parameter for the function (default: null).
     * @return void
     */
    public function mount($id, $name, $action){
        $this->userID = $id;
        $this->userFullName = $name;
        $this->userAction = $action;

        if ($action == 'set')
        {
            $this->db_access = new ACC();
        }
        elseif ($action == 'edit')
        {
            $this->db_access = ACC::findorfail($this->userID);
            $this->db_access_old = $this->db_access;
            $this->access = array_values(array_filter(explode(',', $this->db_access->access)));
            // $this->temp_acc = $this->access;
        }

        $this->modules_list = [
            'Dashboard' => [
                'MODULE' => 'dash_mod',
                'ADD' => null,
                'EDIT' => null,
                'DELETE' => null,
                'CHECKOUT' => null,
                'DETAILS' => null,
                'MULTIPLE CHECKOUT' => null,
                'DIMINISH' => null
            ],
            'Recruitment' => [
                'MODULE' => 'rde_mod',
                'ADD' => 'rde_add',
                'EDIT' => 'rde_edit',
                'DELETE' => 'rde_del',
                'EXPORT' => 'rde_export',
                'CHECKOUT' => null,
                'DETAILS' => null,
                'MULTIPLE CHECKOUT' => null,
                'DIMINISH' => null
            ],
            'Job Vacancy Tracker' => [
                'MODULE' => 'jv_mod',
                'ADD' => 'jv_add',
                'EDIT' => 'jv_edit',
                'DELETE' => 'jv_del',
                'CHECKOUT' => null,
                'DETAILS' => null,
                'MULTIPLE CHECKOUT' => null,
                'DIMINISH' => null
            ],
            'Recruitment Status' => [
                'MODULE' => 'recstat_mod',
                'ADD' => 'recstat_add',
                'EDIT' => 'recstat_edit',
                'DELETE' => 'recstat_del',
                'CHECKOUT' => null,
                'DETAILS' => null,
                'MULTIPLE CHECKOUT' => null,
                'DIMINISH' => null
            ],
            'Recruitment Stages' => [
                'MODULE' => 'recstag_mod',
                'ADD' => 'recstag_add',
                'EDIT' => 'recstag_edit',
                'DELETE' => 'recstag_del',
                'CHECKOUT' => null,
                'DETAILS' => null,
                'MULTIPLE CHECKOUT' => null,
                'DIMINISH' => null
            ],
            'Tracker Status' => [
                'MODULE' => 'trastat_mod',
                'ADD' => 'trastat_add',
                'EDIT' => 'trastat_edit',
                'DELETE' => 'trastat_del',
                'CHECKOUT' => null,
                'DETAILS' => null,
                'MULTIPLE CHECKOUT' => null,
                'DIMINISH' => null
            ],
            'Job Title' => [
                'MODULE' => 'jt_mod',
                'ADD' => 'jt_add',
                'EDIT' => 'jt_edit',
                'DELETE' => 'jt_del',
                'CHECKOUT' => null,
                'DETAILS' => null,
                'MULTIPLE CHECKOUT' => null,
                'DIMINISH' => null
            ],
            'Hiring Manager' => [
                'MODULE' => 'hman_mod',
                'ADD' => 'hman_add',
                'EDIT' => 'hman_edit',
                'DELETE' => 'hman_del',
                'CHECKOUT' => null,
                'DETAILS' => null,
                'MULTIPLE CHECKOUT' => null,
                'DIMINISH' => null
            ],
            'Farm Location' => [
                'MODULE' => 'farmloc_mod',
                'ADD' => 'farmloc_add',
                'EDIT' => 'farmloc_edit',
                'DELETE' => 'farmloc_del',
                'CHECKOUT' => null,
                'DETAILS' => null,
                'MULTIPLE CHECKOUT' => null,
                'DIMINISH' => null
            ],
            'Department Division' => [
                'MODULE' => 'deptdiv_mod',
                'ADD' => 'deptdiv_add',
                'EDIT' => 'deptdiv_edit',
                'DELETE' => 'deptdiv_del',
                'CHECKOUT' => null,
                'DETAILS' => null,
                'MULTIPLE CHECKOUT' => null,
                'DIMINISH' => null
            ],
            'Location' => [
                'MODULE' => 'loc_mod',
                'ADD' => 'loc_add',
                'EDIT' => 'loc_edit',
                'DELETE' => 'loc_del',
                'CHECKOUT' => null,
                'DETAILS' => null,
                'MULTIPLE CHECKOUT' => null,
                'DIMINISH' => null
            ],
            'Users' => [
                'MODULE' => 'users_mod',
                'GRANT' => 'users_grant',
                'EDIT' => null,
                'DELETE' => null,
                'CHECKOUT' => null,
                'DETAILS' => null,
                'MULTIPLE CHECKOUT' => null,
                'DIMINISH' => null
            ],
            'Access' => [
                'MODULE' => 'access_mod',
                'SET' => 'access_set',
                'EDIT' => null,
                'DELETE' => null,
                'CHECKOUT' => null,
                'DETAILS' => null,
                'MULTIPLE CHECKOUT' => null,
                'DIMINISH' => null
            ],
            'Audit' => [
                'MODULE' => 'audit_mod',
                'ADD' => null,
                'EDIT' => null,
                'DELETE' => null,
                'CHECKOUT' => null,
                'DETAILS' => null,
                'MULTIPLE CHECKOUT' => null,
                'DIMINISH' => null
            ],
            'Logout' => [
                'MODULE' => 'logout',
                'ADD' => null,
                'EDIT' => null,
                'DELETE' => null,
                'CHECKOUT' => null,
                'DETAILS' => null,
                'MULTIPLE CHECKOUT' => null,
                'DIMINISH' => null
            ],
            'Candidates' => [
                'MODULE' => 'cnd_mod',
                'ADD' => null,
                'EDIT' => null,
                'DELETE' => null,
                'CHECKOUT' => null,
                'DETAILS' => null,
                'MULTIPLE CHECKOUT' => null,
                'DIMINISH' => null
            ],
        ];
    }

    /**
     * Sets the access for the user.
     *
     * @return void
     */
    public function set_access()
    {
        $user_id = (int) $this->userID;
        if ($this->userAction == 'set')
        {
            $user = User::findorfail($user_id);
            $this->db_access->user_id = $user_id;
        }else{
            $user = User::findorfail($this->db_access->user_id);
        }

        $this->db_access->farm_location_id = $user->farm_location_id;
        $this->db_access->department_division_id = $user->department_division_id;
        $this->db_access->action = "NULL";
        $this->db_access->access = "," . implode(",", $this->temp_acc);
        $this->db_access->save();

        $log_entry = [
            $this->userAction,
            'accesses',
            (isset($this->db_access_old) ? $this->db_access_old : ''),
            $this->db_access,
        ];
        AC::logEntry($log_entry);

        session()->flash('success', 'User Access Has Been ' . ($this->userAction == 'set' ? 'Set' : 'Updated') . ' For ' . $this->userFullName);
        redirect('/access');
    }


    /**
     * Renders the view for user access.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function render()
    {
        return view('livewire.access.user-access');
    }

}
