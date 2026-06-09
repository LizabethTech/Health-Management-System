<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once 'db.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

function generatePatientId() {
    return 'HMS-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
}

function respond($data) {
    echo json_encode($data);
    exit;
}

switch ($action) {

    // ── REGISTRATION 
    case 'register_patient':
        try {
            $pdo = getDB();
            $pid = generatePatientId();
            $stmt = $pdo->prepare("
                INSERT INTO patients 
                (patient_id, full_name, date_of_birth, gender, phone, address, emergency_contact, emergency_phone, blood_group, allergies, is_emergency)
                VALUES (?,?,?,?,?,?,?,?,?,?,?)
            ");
            $stmt->execute([
                $pid,
                trim($_POST['full_name']),
                $_POST['dob'],
                $_POST['gender'],
                trim($_POST['phone']),
                trim($_POST['address'] ?? ''),
                trim($_POST['emergency_contact'] ?? ''),
                trim($_POST['emergency_phone'] ?? ''),
                trim($_POST['blood_group'] ?? ''),
                trim($_POST['allergies'] ?? ''),
                (int)($_POST['is_emergency'] ?? 0)
            ]);
            respond(['success' => true, 'patient_id' => $pid, 'message' => 'Patient registered successfully']);
        } catch (Exception $e) {
            respond(['success' => false, 'message' => $e->getMessage()]);
        }
        break;

    // TRIAGE 
    case 'save_triage':
        try {
            $pdo = getDB();
            // Validate patient exists
            $check = $pdo->prepare("SELECT id FROM patients WHERE patient_id = ?");
            $check->execute([$_POST['patient_id']]);
            if (!$check->fetch()) respond(['success' => false, 'message' => 'Patient ID not found']);

            $stmt = $pdo->prepare("
                INSERT INTO triage 
                (patient_id, weight, height, blood_pressure, temperature, pulse_rate, oxygen_saturation, chief_complaint, triage_level, triage_notes)
                VALUES (?,?,?,?,?,?,?,?,?,?)
            ");
            $stmt->execute([
                trim($_POST['patient_id']),
                $_POST['weight'] ?: null,
                $_POST['height'] ?: null,
                trim($_POST['blood_pressure'] ?? ''),
                $_POST['temperature'] ?: null,
                $_POST['pulse_rate'] ?: null,
                $_POST['oxygen_saturation'] ?: null,
                trim($_POST['chief_complaint']),
                $_POST['triage_level'],
                trim($_POST['triage_notes'] ?? '')
            ]);
            respond(['success' => true, 'message' => 'Triage data saved successfully']);
        } catch (Exception $e) {
            respond(['success' => false, 'message' => $e->getMessage()]);
        }
        break;

    // CONSULTATION 
    case 'save_consultation':
        try {
            $pdo = getDB();
            $check = $pdo->prepare("SELECT id FROM patients WHERE patient_id = ?");
            $check->execute([$_POST['patient_id']]);
            if (!$check->fetch()) respond(['success' => false, 'message' => 'Patient ID not found']);

            $stmt = $pdo->prepare("
                INSERT INTO consultations 
                (patient_id, doctor_name, department, diagnosis, prescription, referral, consultation_notes, follow_up_date)
                VALUES (?,?,?,?,?,?,?,?)
            ");
            $stmt->execute([
                trim($_POST['patient_id']),
                trim($_POST['doctor_name']),
                trim($_POST['department']),
                trim($_POST['diagnosis']),
                trim($_POST['prescription'] ?? ''),
                $_POST['referral'],
                trim($_POST['consultation_notes'] ?? ''),
                $_POST['follow_up_date'] ?: null
            ]);
            respond(['success' => true, 'message' => 'Consultation saved successfully']);
        } catch (Exception $e) {
            respond(['success' => false, 'message' => $e->getMessage()]);
        }
        break;

    // LABORATORY 
    case 'save_lab':
        try {
            $pdo = getDB();
            $check = $pdo->prepare("SELECT id FROM patients WHERE patient_id = ?");
            $check->execute([$_POST['patient_id']]);
            if (!$check->fetch()) respond(['success' => false, 'message' => 'Patient ID not found']);

            $tests = json_decode($_POST['tests'], true);
            if (empty($tests)) respond(['success' => false, 'message' => 'No tests selected']);

            $stmt = $pdo->prepare("
                INSERT INTO laboratory (patient_id, test_name, test_type, requested_by)
                VALUES (?,?,?,?)
            ");
            foreach ($tests as $test) {
                $stmt->execute([
                    trim($_POST['patient_id']),
                    $test['name'],
                    $test['type'],
                    trim($_POST['requested_by'])
                ]);
            }
            respond(['success' => true, 'message' => count($tests) . ' test(s) requested successfully']);
        } catch (Exception $e) {
            respond(['success' => false, 'message' => $e->getMessage()]);
        }
        break;

    case 'update_lab_result':
        try {
            $pdo = getDB();
            $stmt = $pdo->prepare("UPDATE laboratory SET results=?, status=?, completed_time=NOW() WHERE id=?");
            $stmt->execute([trim($_POST['results']), $_POST['status'], (int)$_POST['lab_id']]);
            respond(['success' => true, 'message' => 'Lab result updated']);
        } catch (Exception $e) {
            respond(['success' => false, 'message' => $e->getMessage()]);
        }
        break;

    // PHARMACY 
    case 'save_pharmacy':
        try {
            $pdo = getDB();
            $check = $pdo->prepare("SELECT id FROM patients WHERE patient_id = ?");
            $check->execute([$_POST['patient_id']]);
            if (!$check->fetch()) respond(['success' => false, 'message' => 'Patient ID not found']);

            $meds = json_decode($_POST['medications'], true);
            if (empty($meds)) respond(['success' => false, 'message' => 'No medications entered']);

            $stmt = $pdo->prepare("
                INSERT INTO pharmacy (patient_id, medication, dosage, frequency, duration, quantity, prescribed_by)
                VALUES (?,?,?,?,?,?,?)
            ");
            foreach ($meds as $med) {
                $stmt->execute([
                    trim($_POST['patient_id']),
                    $med['medication'],
                    $med['dosage'],
                    $med['frequency'],
                    $med['duration'],
                    (int)$med['quantity'],
                    trim($_POST['prescribed_by'])
                ]);
            }
            respond(['success' => true, 'message' => 'Medications saved successfully']);
        } catch (Exception $e) {
            respond(['success' => false, 'message' => $e->getMessage()]);
        }
        break;

    case 'dispense_medication':
        try {
            $pdo = getDB();
            $stmt = $pdo->prepare("UPDATE pharmacy SET status='Dispensed', dispensed_time=NOW() WHERE id=?");
            $stmt->execute([(int)$_POST['pharm_id']]);
            respond(['success' => true, 'message' => 'Medication dispensed']);
        } catch (Exception $e) {
            respond(['success' => false, 'message' => $e->getMessage()]);
        }
        break;

    // SEARCH & LOOKUP 
    case 'search_patient':
        try {
            $pdo = getDB();
            $q = '%' . trim($_GET['q']) . '%';
            $stmt = $pdo->prepare("
                SELECT patient_id, full_name, date_of_birth, gender, phone, blood_group, is_emergency, registration_date
                FROM patients WHERE patient_id LIKE ? OR full_name LIKE ? OR phone LIKE ?
                ORDER BY registration_date DESC LIMIT 20
            ");
            $stmt->execute([$q, $q, $q]);
            respond(['success' => true, 'data' => $stmt->fetchAll()]);
        } catch (Exception $e) {
            respond(['success' => false, 'message' => $e->getMessage()]);
        }
        break;

    case 'get_patient':
        try {
            $pdo = getDB();
            $stmt = $pdo->prepare("SELECT * FROM patients WHERE patient_id = ?");
            $stmt->execute([trim($_GET['patient_id'])]);
            $patient = $stmt->fetch();
            if (!$patient) respond(['success' => false, 'message' => 'Patient not found']);

            $triage = $pdo->prepare("SELECT * FROM triage WHERE patient_id = ? ORDER BY triage_time DESC");
            $triage->execute([$_GET['patient_id']]);

            $consult = $pdo->prepare("SELECT * FROM consultations WHERE patient_id = ? ORDER BY consultation_time DESC");
            $consult->execute([$_GET['patient_id']]);

            $lab = $pdo->prepare("SELECT * FROM laboratory WHERE patient_id = ? ORDER BY requested_time DESC");
            $lab->execute([$_GET['patient_id']]);

            $pharm = $pdo->prepare("SELECT * FROM pharmacy WHERE patient_id = ? ORDER BY prescribed_time DESC");
            $pharm->execute([$_GET['patient_id']]);

            respond([
                'success' => true,
                'patient' => $patient,
                'triage' => $triage->fetchAll(),
                'consultations' => $consult->fetchAll(),
                'laboratory' => $lab->fetchAll(),
                'pharmacy' => $pharm->fetchAll()
            ]);
        } catch (Exception $e) {
            respond(['success' => false, 'message' => $e->getMessage()]);
        }
        break;

    // DASHBOARD STATS 
    case 'get_stats':
        try {
            $pdo = getDB();
            $today = date('Y-m-d');
            $stats = [];

            $r = $pdo->query("SELECT COUNT(*) FROM patients WHERE DATE(registration_date)='$today'")->fetchColumn();
            $stats['today_registrations'] = (int)$r;

            $r = $pdo->query("SELECT COUNT(*) FROM patients WHERE is_emergency=1 AND DATE(registration_date)='$today'")->fetchColumn();
            $stats['today_emergency'] = (int)$r;

            $r = $pdo->query("SELECT COUNT(*) FROM triage WHERE DATE(triage_time)='$today'")->fetchColumn();
            $stats['today_triage'] = (int)$r;

            $r = $pdo->query("SELECT COUNT(*) FROM consultations WHERE DATE(consultation_time)='$today'")->fetchColumn();
            $stats['today_consultations'] = (int)$r;

            $r = $pdo->query("SELECT COUNT(*) FROM laboratory WHERE status='Pending'")->fetchColumn();
            $stats['pending_labs'] = (int)$r;

            $r = $pdo->query("SELECT COUNT(*) FROM pharmacy WHERE status='Pending'")->fetchColumn();
            $stats['pending_pharmacy'] = (int)$r;

            $r = $pdo->query("SELECT COUNT(*) FROM patients")->fetchColumn();
            $stats['total_patients'] = (int)$r;

            respond(['success' => true, 'stats' => $stats]);
        } catch (Exception $e) {
            respond(['success' => false, 'message' => $e->getMessage()]);
        }
        break;

    case 'get_pending_labs':
        try {
            $pdo = getDB();
            $stmt = $pdo->query("
                SELECT l.*, p.full_name FROM laboratory l
                JOIN patients p ON p.patient_id = l.patient_id
                WHERE l.status != 'Completed'
                ORDER BY l.requested_time DESC LIMIT 50
            ");
            respond(['success' => true, 'data' => $stmt->fetchAll()]);
        } catch (Exception $e) {
            respond(['success' => false, 'message' => $e->getMessage()]);
        }
        break;

    case 'get_pending_pharmacy':
        try {
            $pdo = getDB();
            $stmt = $pdo->query("
                SELECT ph.*, p.full_name FROM pharmacy ph
                JOIN patients p ON p.patient_id = ph.patient_id
                WHERE ph.status = 'Pending'
                ORDER BY ph.prescribed_time DESC LIMIT 50
            ");
            respond(['success' => true, 'data' => $stmt->fetchAll()]);
        } catch (Exception $e) {
            respond(['success' => false, 'message' => $e->getMessage()]);
        }
        break;

    case 'get_recent_patients':
        try {
            $pdo = getDB();
            $stmt = $pdo->query("
                SELECT patient_id, full_name, gender, phone, blood_group, is_emergency, registration_date
                FROM patients ORDER BY registration_date DESC LIMIT 10
            ");
            respond(['success' => true, 'data' => $stmt->fetchAll()]);
        } catch (Exception $e) {
            respond(['success' => false, 'message' => $e->getMessage()]);
        }
        break;

    default:
        respond(['success' => false, 'message' => 'Unknown action: ' . $action]);
}
?>
