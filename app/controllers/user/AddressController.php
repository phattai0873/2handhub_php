<?php
require_once __DIR__ . '/../../models/UserAddress.php';

class AddressController {
    private $userAddressModel;

    public function __construct($pdo) {
        $this->userAddressModel = new UserAddress($pdo);
    }
    public function setDefaultAddress() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $addressId = $_POST['address_id']?? null ;
        $userId = $_SESSION['user']['user_id'] ?? null;
        if (!$userId) {
            echo json_encode(['status' => 'error', 'message' => 'Bạn chưa đăng nhập']);
            return;
        }

        $result = $this->userAddressModel->setDefaultAddress($userId, $addressId);
        if ($result) {
            echo json_encode(['status' => 'success', 'message' => 'Địa chỉ đã được đặt làm mặc định']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Không thể đặt địa chỉ này làm mặc định']);
        }
    }

    public function add() {
        header('Content-Type: application/json; charset=utf-8');
        if(session_status() === PHP_SESSION_NONE) 
            session_start();

        $input = json_decode(file_get_contents("php://input"), true);

        $data = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($input) {
                $data = [
                    'user_id'      => $input['user_id'] ?? $_SESSION['user']['user_id'] ?? null,
                    'address_line' => $input['address_line'] ?? null,
                    'ward'         => $input['ward'] ?? null,
                    'district'     => $input['district'] ?? null,
                    'city'         => $input['city'] ?? null
                ];
            } else {
                $data = [
                    'user_id'      => $_POST['user_id'] ?? $_SESSION['user']['user_id'] ?? null,
                    'address_line' => $_POST['address_line'] ?? null,
                    'ward'         => $_POST['ward'] ?? null,
                    'district'     => $_POST['district'] ?? null,
                    'city'         => $_POST['city'] ?? null
                ];
            }

            if (in_array(null, $data, true)) {
                echo json_encode([
                    'status'  => 'error',
                    'message' => 'Thiếu dữ liệu!',
                    'data'    => $data
                ], JSON_UNESCAPED_UNICODE);
                return;
            }

            $saved = $this->userAddressModel->save_address($data);

            if ($saved) {
                echo json_encode([
                    'status'  => 'success',
                    'message' => 'Thêm địa chỉ thành công!'
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'status'  => 'error',
                    'message' => 'Lỗi khi lưu vào database!'
                ], JSON_UNESCAPED_UNICODE);
            }
        } else {
            echo json_encode([
                'status'  => 'error',
                'message' => 'Yêu cầu không hợp lệ!'
            ], JSON_UNESCAPED_UNICODE);
        }
    }



    public function updateAddress() {
        header('Content-Type: application/json; charset=utf-8');
        if(session_status() === PHP_SESSION_NONE) 
        session_start();

        try {
            // Lấy user_id từ session
            $userId = $_SESSION['user']['user_id'] ?? null;

            if (!$userId) {
                echo json_encode([
                    'status'  => 'error',
                    'message' => 'Bạn chưa đăng nhập'
                ]);
                return;
            }

            $data = [
                'address_id'   => $_POST['address_id']   ?? null,
                'address_line' => $_POST['address_line'] ?? null,
                'city'         => $_POST['city']         ?? null,
                'district'     => $_POST['district']     ?? null,
                'ward'         => $_POST['ward']         ?? null,
                'user_id'      => $userId
            ];

            if (!$data['address_id'] || !$data['address_line']) {
                echo json_encode([
                    'status'  => 'error',
                    'message' => 'Thiếu dữ liệu cần thiết'
                ]);
                return;
            }

            $result = $this->userAddressModel->updateAddress($data);

            if ($result) {
                echo json_encode([
                    'status'  => 'success',
                    'message' => 'Địa chỉ đã được cập nhật thành công'
                ]);
            } else {
                echo json_encode([
                    'status'  => 'error',
                    'message' => 'Không thể cập nhật địa chỉ (có thể sai address_id hoặc không thuộc user này)'
                ]);
            }
        } catch (\Exception $e) {
            echo json_encode([
                'status'  => 'error',
                'message' => 'Lỗi khi cập nhật địa chỉ: ' . $e->getMessage()
            ]);
        }
    }


    public function deleteAddress() {
        try {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            $input = json_decode(file_get_contents('php://input'), true);

            $data = [
                'address_id' => $input['address_id'] ?? $_POST['address_id'] ?? null,
                'user_id'    => $input['user_id'] ?? ($_SESSION['user']['user_id'] ?? null)
            ];

            if (!$data['address_id'] || !$data['user_id']) {
                $missing = [];
                if (!$data['address_id']) $missing[] = 'address_id';
                if (!$data['user_id'])    $missing[] = 'user_id';

                echo json_encode([
                    'status'  => 'error',
                    'message' => 'Thiếu thông tin: ' . implode(', ', $missing)
                ]);
                return;
            }


            $result = $this->userAddressModel->deleteAddress($data);

            echo json_encode([
                'status'  => $result ? 'success' : 'error',
                'message' => $result ? 'Địa chỉ đã được xóa thành công' : 'Không thể xóa địa chỉ'
            ]);

        } catch (\Exception $e) {
            echo json_encode([
                'status'  => 'error',
                'message' => 'Địa chỉ này đang được sử dụng, không thể xóa.' 
            ]);
        }
    }

    public function getAddresses($userId) {
        $addresses = $this->userAddressModel->getAddressByUserId($userId);
        echo json_encode($addresses);
    }


}
