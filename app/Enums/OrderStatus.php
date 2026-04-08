<?php

namespace App\Enums;

class OrderStatus
{

    const NEW = 'NEW';

    const CONFIRMED = 'CONFIRMED';

    const PREPARING = 'PREPARING';

    const READY = 'READY';

    const RECEIVED = 'RECEIVED';

    const OUT_FOR_DELIVERY = 'OUT_FOR_DELIVERY';

    const DELIVERED = 'DELIVERED';

    const CANCELLED = 'CANCELLED';

}
