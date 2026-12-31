@extends('layouts.admin')

@section('title', 'Дозволи ролі')
@section('page', 'Дозволи ролі')

@section('content')
    @php
        $resourceLabels = __('permissions.resources', [], 'uk');
        $actionLabels = __('permissions.actions', [], 'uk');
        $roleLabels = __('permissions.roles', [], 'uk');

        $roleLabel = $roleLabels[Str::slug($role->name)] ?? Str::headline($role->name);
    @endphp

    <div class="page-heading">
        <div>
            <div class="eyebrow">WORKSPACE / ROLES</div>
            <h1>Дозволи ролі</h1>
            <p>Керування доступом для ролі {{ $roleLabel }}.</p>
        </div>

        <a href="{{ route('admin.roles.index') }}" class="button button-secondary">
            <i data-lucide="arrow-left"></i>
            Назад до ролей
        </a>
    </div>

    <form
        action="{{ route('admin.roles.syncPermissions', $role->id) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        <div class="permissions-toolbar">
            <div>
                <h3>{{ $role->name }}</h3>
                <p>Вибери дозволи, які будуть доступні цій ролі.</p>
            </div>

            <button type="submit" class="button button-primary">
                <i data-lucide="save"></i>
                Зберегти зміни
            </button>
        </div>

        <div class="permissions-grid">
            @foreach($permissions as $resource => $items)
                <div class="panel permission-card">
                    <div class="permission-card-header">
                        <div class="permission-resource">
                            <span class="permission-resource-icon">
                                <i data-lucide="shield"></i>
                            </span>

                            <div>
                                <h3>{{ $resourceLabels[$resource] ?? Str::headline($resource) }}</h3>
                                <p>{{ $items->count() }} дозволів</p>
                            </div>
                        </div>

                        <label class="select-all-label">
                            <input
                                type="checkbox"
                                class="permission-select-all"
                            >
                            <span>Вибрати всі</span>
                        </label>
                    </div>

                    <div class="permission-list">
                        @foreach($items as $permission)
                            @php
                                $action = Str::after($permission->name, '.');
                            @endphp

                            <label class="permission-item">
                                <input
                                    type="checkbox"
                                    name="permissions[]"
                                    value="{{ $permission->id }}"
                                    class="permission-checkbox"
                                    @checked(in_array($permission->id, $assignedPermissions))
                                >

                                <span class="permission-item-content">
                                    <span class="permission-action">
                                        {{ $actionLabels[$action] ?? Str::headline($action) }}
                                    </span>

                                    <span class="permission-name">
                                        {{ $actionLabels[$action] ?? Str::headline($action) }}
                                    </span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div class="permissions-footer">
            <span>Не забудь зберегти зміни після вибору дозволів.</span>

            <button type="submit" class="button button-primary">
                <i data-lucide="save"></i>
                Зберегти дозволи
            </button>
        </div>
    </form>
@endsection
