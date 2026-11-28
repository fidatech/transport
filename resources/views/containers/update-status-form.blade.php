<div class="btn-group">
    <button type="button" class="btn {{ $container->status == 'Arrived' ? 'btn-primary' : ($container->status == 'Sealed' ? 'btn-secondary' : 'btn-warning') }} dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
        {{ $container->status }}
    </button>
    <ul class="dropdown-menu">
        <li>
            <form action="{{ route('containers.update-status', ['container' => $container->id, 'status' => 'Sealed']) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="dropdown-item {{ $container->status == 'Sealed' ? 'disabled' : '' }}">Sealed</button>
            </form>
        </li>
        <li>
            <form action="{{ route('containers.update-status', ['container' => $container->id, 'status' => 'Arrived']) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="dropdown-item {{ $container->status == 'Arrived' ? 'disabled' : '' }}">Arrived</button>
            </form>
        </li>
        <li>
            <form action="{{ route('containers.update-status', ['container' => $container->id, 'status' => 'Loading']) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="dropdown-item {{ $container->status == 'Loading' ? 'disabled' : '' }}">Loading</button>
            </form>
        </li>
    </ul>
</div>
