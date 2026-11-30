<?php

namespace App\Utils;

class Constant
{
    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';
    const STATUS_DELETED = 'deleted';
    

    public static $getStatusList = [
        'CM_SUCCESS'      => ['CM_SUCCESS', 'Thành công'],
        'CM_BAD_REQUEST'  => ['CM_BAD_REQUEST', 'Yêu cầu không hợp lệ'],
        'CM_UNAUTHORIZED' => ['CM_UNAUTHORIZED', 'Chưa xác thực'],
        'CM_FORBIDDEN'    => ['CM_FORBIDDEN', 'Không có quyền'],
        'CM_NOT_FOUND'    => ['CM_NOT_FOUND', 'Không tìm thấy'],
        'CM_SERVER_ERROR' => ['CM_SERVER_ERROR', 'Lỗi server'],
        'CM_TOKEN_INVALID' => ['CM_TOKEN_INVALID', 'Token không hợp lệ'],
        'CM_TOKEN_EXPIRED' => ['CM_TOKEN_EXPIRED', 'Token hết hạn'],
        'CM_AUTHENTICATION_FAILED' => ['CM_AUTHENTICATION_FAILED', 'Thông tin tài khoản hoặc mật khẩu không đúng'],
        'CM_ERROR' => ['CM_ERROR', 'Lỗi hệ thống'], 
    ];
}