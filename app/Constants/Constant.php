<?php 
namespace App\Constants;

class Constant
{

    #STATUS PROMO
    const STATUS_NON_AKTIF  = 0;
    const STATUS_ACTIVE     = 1;
    const STATUS_SUSPENDED  = 2;
    const STATUS_INACTIVE   = 3;
    const STATUS_DELETED    = 4;

    #ROLE
    const CUSTOMER          = 0;
    const SYSTEM_ADMIN      = 1;
    const OWNER             = 2;
    const CUSTOMER_SERVICES = 3;
    const DRIVER            = 4;

    #status order
    const ORDER_DRAFT            = 0;
    const ORDER_WAITING          = 1;
    const ORDER_PAYMENT_SUCCESS  = 2;
    const ORDER_PAYMENT_FAILED   = 3;
    const ORDER_CONFIRM          = 4;
    const ORDER_CANCEL           = 5;
    const ORDER_ONPROGRESS       = 6;
    const ORDER_SAMPAI_TUJUAN    = 7;
    const ORDER_DONE             = 8;
    const ORDER_CANCEL_DRAFT     = 9;
    const ORDER_CANCELED_BY_CUSTOMER = 10;

    #is delete colom
    const DELETE_IS_DELETE       = 1;
    const DELETE_NOT_IS_DELETE   = 0;

    #status order manager
    const ORDER_MANAGER_NEW_ORDER           = 0;
    const ORDER_MANAGER_DRIVER_ASSIGNED     = 1;
    const ORDER_MANAGER_COMPLETED           = 2;
    const ORDER_MANAGER_CANCELED            = 3;

    #UMA
    const PLATFORM_SATU                     = 1;


    const MAX_IMAGE_SIZE = 1048; //in KB
    
} 
