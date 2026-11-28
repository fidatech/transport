<div class="btn-group">
    <button type="button" class="btn {{ $container->payment_status == 'paid' ? 'btn-primary' : ($container->payment_status == 'unpaid' ? 'btn-danger text-white' : '') }} dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
        {{ strtoupper($container->payment_status) }}
    </button>
    <ul class="dropdown-menu">
        <li>
            <form action="{{ route('containers.update-payment-status', ['container' => $container->id, 'payment_status' => 'paid']) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="dropdown-item {{ $container->payment_status == 'paid' ? 'disabled' : '' }}">PAID</button>
            </form>
        </li>
        <li>
            <form action="{{ route('containers.update-payment-status', ['container' => $container->id, 'payment_status' => 'unpaid']) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="dropdown-item {{ $container->payment_status == 'unpaid' ? 'disabled' : '' }}">UNPAID</button>
            </form>
        </li>
    </ul>
</div>
