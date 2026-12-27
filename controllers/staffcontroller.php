<?php

class StaffController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("staffmodel");
    }

    public function index() {
        $records = $this->model->readAll();
        $this->view("staffs", [
            "staffs" => $records,
            "flash" => $this->pullFlash(),
        ]);
    }

    public function save() {
        $data = $this->formData(true);
        $this->model->create($data);
        $this->flash('Staff created successfully.', 'success');
        redirectTo('staffcontroller');
    }

    public function edit($id) {
        $astaff = $this->model->readById($id);
        if (!$astaff) { abortRequest(404, 'Record not found.'); }
        $this->view("staffs", [
            "astaff" => $astaff,
            "staffs" => $this->model->readAll(),
            "flash" => $this->pullFlash(),
        ]);
    }

    public function update() {
        $data = $this->formData(false) + $this->fields(['original_staff_num']);
        $this->model->update($data);

        // Keep active session details in sync if Admin edits their own account
        if (isset($_SESSION['user']['fld_staff_num'])
            && $_SESSION['user']['fld_staff_num'] === $data['original_staff_num']) {
            $_SESSION['user']['fld_staff_num'] = $data['staff_num'];
            $_SESSION['user']['fld_staff_name'] = $data['staff_name'];
            $_SESSION['user']['fld_staff_email'] = $data['staff_email'];
            $_SESSION['user']['fld_staff_role'] = $data['staff_role'];
        }

        $this->flash('Staff updated successfully.', 'success');
        redirectTo('staffcontroller');
    }

    public function delete($id) {
        $astaff = $this->model->readById($id);
        if (!$astaff) { abortRequest(404, 'Record not found.'); }

        if ((currentUser()['fld_staff_num'] ?? '') === $id) {
            $this->flash('You cannot delete the currently signed-in Admin account.', 'danger');
            redirectTo('staffcontroller');
        }

        $this->model->delete($id);
        $this->flash('Staff deleted successfully.', 'danger');
        redirectTo('staffcontroller');
    }

    private function formData($requirePassword) {
        $data = $this->fields(['staff_num', 'staff_name', 'staff_phone', 'staff_email', 'staff_role']);
        if (!preg_match('/^[A-Za-z0-9_-]+$/D', $data['staff_num'])) {
            abortRequest(422, 'Use letters, numbers, underscores or hyphens in the ID.');
        }
        if (!filter_var($data['staff_email'], FILTER_VALIDATE_EMAIL)) {
            abortRequest(422, 'Enter a valid staff email address.');
        }
        if (!in_array($data['staff_role'], ['Admin', 'Normal Staff'], true)) {
            abortRequest(422, 'Select a valid staff role.');
        }

        $password = (string) ($_POST['staff_password'] ?? '');
        if ($requirePassword && trim($password) === '') {
            abortRequest(422, 'Please enter a password for the staff member.');
        }
        if (mb_strlen($password) > 255) {
            abortRequest(422, 'Password length exceeds maximum limit.');
        }
        $data['staff_password'] = $password;

        return $data;
    }
}
