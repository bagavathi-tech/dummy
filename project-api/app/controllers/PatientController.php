<?php

class PatientController {
    private $patientModel;

    public function __construct() {
        $this->patientModel = new Patient();
    }

    public function index() {
        $patients = $this->patientModel->getAll();
        
        Response::success('Patients retrieved successfully', [
            'patients' => $patients,
            'count' => count($patients)
        ]);
    }

    public function show($id) {
        $patient = $this->patientModel->findById($id);

        if (!$patient) {
            Response::notFound('Patient not found');
        }

        Response::success('Patient retrieved successfully', [
            'patient' => $patient
        ]);
    }

    public function store() {
        $data = JsonMiddleware::getBody();

        // Validate required fields
        $errors = [];
        
        if (empty($data['name'])) {
            $errors['name'] = 'Name is required';
        }
        
        if (empty($data['age'])) {
            $errors['age'] = 'Age is required';
        } elseif (!is_numeric($data['age']) || $data['age'] < 0 || $data['age'] > 150) {
            $errors['age'] = 'Age must be a valid number between 0 and 150';
        }
        
        if (empty($data['gender'])) {
            $errors['gender'] = 'Gender is required';
        }
        
        if (empty($data['phone'])) {
            $errors['phone'] = 'Phone is required';
        }
        
        if (empty($data['address'])) {
            $errors['address'] = 'Address is required';
        }

        if (!empty($errors)) {
            Response::validationError($errors);
        }

        // Create patient
        $patientData = [
            'name' => $data['name'],
            'age' => $data['age'],
            'gender' => $data['gender'],
            'phone' => $data['phone'],
            'address' => $data['address']
        ];

        $patientId = $this->patientModel->create($patientData);

        if ($patientId) {
            $patient = $this->patientModel->findById($patientId);
            Response::success('Patient created successfully', [
                'patient' => $patient
            ], 201);
        } else {
            Response::error('Failed to create patient', 500);
        }
    }

    public function update($id) {
        $patient = $this->patientModel->findById($id);

        if (!$patient) {
            Response::notFound('Patient not found');
        }

        $data = JsonMiddleware::getBody();

        // Validate required fields
        $errors = [];
        
        if (empty($data['name'])) {
            $errors['name'] = 'Name is required';
        }
        
        if (empty($data['age'])) {
            $errors['age'] = 'Age is required';
        } elseif (!is_numeric($data['age']) || $data['age'] < 0 || $data['age'] > 150) {
            $errors['age'] = 'Age must be a valid number between 0 and 150';
        }
        
        if (empty($data['gender'])) {
            $errors['gender'] = 'Gender is required';
        }
        
        if (empty($data['phone'])) {
            $errors['phone'] = 'Phone is required';
        }
        
        if (empty($data['address'])) {
            $errors['address'] = 'Address is required';
        }

        if (!empty($errors)) {
            Response::validationError($errors);
        }

        // Update patient
        $patientData = [
            'name' => $data['name'],
            'age' => $data['age'],
            'gender' => $data['gender'],
            'phone' => $data['phone'],
            'address' => $data['address']
        ];

        if ($this->patientModel->update($id, $patientData)) {
            $updatedPatient = $this->patientModel->findById($id);
            Response::success('Patient updated successfully', [
                'patient' => $updatedPatient
            ]);
        } else {
            Response::error('Failed to update patient', 500);
        }
    }

    public function destroy($id) {
        $patient = $this->patientModel->findById($id);

        if (!$patient) {
            Response::notFound('Patient not found');
        }

        if ($this->patientModel->delete($id)) {
            Response::success('Patient deleted successfully');
        } else {
            Response::error('Failed to delete patient', 500);
        }
    }
}
