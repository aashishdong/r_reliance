@props(['permissions', 'rolePermissions' => []])

<!--begin::Permissions Table-->
<div class="card mt-5">
    <!--begin::Card header-->
    <div class="card-header">
        <div class="card-title">
            <h3 class="fw-bold m-0">Permissions</h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Search-->
            <div class="d-flex align-items-center position-relative">
                {!! getIcon('magnifier', 'fs-3 position-absolute ms-3') !!}
                <input type="text"
                       id="permission-search"
                       class="form-control form-control-sm form-control-solid w-250px ps-10"
                       placeholder="Search permissions..."
                       autocomplete="off">
            </div>
            <!--end::Search-->
        </div>
    </div>
    <!--end::Card header-->

    <!--begin::Card body-->
    <div class="card-body p-0">
        @php
            // Get unique abilities (view, create, edit, delete, etc.)
            $abilities = [];
            foreach($permissions as $modulePermissions) {
                foreach($modulePermissions as $permission) {
                    $parts = explode(' ', $permission->name);
                    if(count($parts) > 0) {
                        $ability = $parts[0];
                        if(!in_array($ability, $abilities)) {
                            $abilities[] = $ability;
                        }
                    }
                }
            }
        @endphp

        <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
            <table class="table table-row-bordered table-row-gray-300 align-middle gs-0 gy-4" id="permissions-table">
                <!--begin::Table head-->
                <thead style="position: sticky; top: 0; z-index: 10; background-color: #f5f8fa;">
                    <tr class="fw-bold text-muted">
                        <th class="min-w-150px ps-5">Module</th>
                        @foreach($abilities as $ability)
                        <th class="text-center min-w-100px">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <input class="form-check-input select-all-ability"
                                    type="checkbox"
                                    data-ability="{{ $ability }}"
                                    id="select_all_{{ $ability }}">
                                <label class="form-label mb-0 text-capitalize fw-bold" for="select_all_{{ $ability }}">
                                    {{ $ability === 'write' ? 'edit' : $ability }}
                                </label>
                            </div>
                        </th>
                        @endforeach
                    </tr>
                </thead>
                <!--end::Table head-->

                <!--begin::Table body-->
                <tbody id="permissions-tbody">
                    @foreach($permissions as $module => $modulePermissions)
                    <tr data-module="{{ $module }}">
                        <td class="ps-5">
                            <div class="d-flex align-items-center">
                                <span class="text-gray-800 fw-bold text-capitalize fs-6">{{ $module }}</span>
                            </div>
                        </td>

                        @foreach($abilities as $ability)
                        <td class="text-center">
                            @php
                                $permissionName = $ability . ' ' . $module;
                                $permission = $modulePermissions->firstWhere('name', $permissionName);
                            @endphp

                            @if($permission)
                            <div class="form-check form-check-custom form-check-solid form-check-sm justify-content-center">
                                <input class="form-check-input permission-checkbox"
                                       type="checkbox"
                                       name="permissions[]"
                                       value="{{ $permission->name }}"
                                       id="permission_{{ $permission->id }}"
                                       data-module="{{ $module }}"
                                       data-ability="{{ $ability }}"
                                       data-permission-name="{{ $permissionName }}"
                                       {{ in_array($permission->name, old('permissions', $rolePermissions)) ? 'checked' : '' }}>
                            </div>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
                <!--end::Table body-->
            </table>
        </div>

        <!--begin::No results message-->
        <div id="no-results-message" class="text-center py-10 d-none">
            <div class="text-gray-600 fs-5">
                {!! getIcon('file-deleted', 'fs-3x text-gray-400 mb-3') !!}
                <p class="fw-semibold mb-0">No permissions found</p>
                <p class="text-muted fs-7">Try adjusting your search terms</p>
            </div>
        </div>
        <!--end::No results message-->
    </div>
    <!--end::Card body-->
</div>
<!--end::Permissions Table-->

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.getElementById('permission-search');
    const tableBody = document.getElementById('permissions-tbody');
    const noResultsMessage = document.getElementById('no-results-message');
    const table = document.getElementById('permissions-table');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            const rows = tableBody.querySelectorAll('tr');
            let visibleCount = 0;

            rows.forEach(row => {
                const module = row.dataset.module.toLowerCase();
                const checkboxes = row.querySelectorAll('.permission-checkbox');
                let hasMatch = false;

                // Check if module name matches
                if (module.includes(searchTerm)) {
                    hasMatch = true;
                } else {
                    // Check if any permission name matches
                    checkboxes.forEach(checkbox => {
                        const permissionName = checkbox.dataset.permissionName.toLowerCase();
                        if (permissionName.includes(searchTerm)) {
                            hasMatch = true;
                        }
                    });
                }

                if (hasMatch || searchTerm === '') {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Show/hide no results message
            if (visibleCount === 0 && searchTerm !== '') {
                table.style.display = 'none';
                noResultsMessage.classList.remove('d-none');
            } else {
                table.style.display = '';
                noResultsMessage.classList.add('d-none');
            }

            // Update select all checkboxes after filtering
            updateAllSelectAllCheckboxes();
        });

        // Clear search on Escape key
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                this.value = '';
                this.dispatchEvent(new Event('input'));
                this.blur();
            }
        });
    }


    // Select all permissions for an ability (column)
    document.querySelectorAll('.select-all-ability').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const ability = this.dataset.ability;
            const isChecked = this.checked;
            const abilityCheckboxes = document.querySelectorAll(`.permission-checkbox[data-ability="${ability}"]`);

            abilityCheckboxes.forEach(cb => {
                // Only check visible checkboxes
                const row = cb.closest('tr');
                if (row.style.display !== 'none') {
                    cb.checked = isChecked;

                    // Handle view dependency
                    if (isChecked && ability !== 'view') {
                        // If any ability is selected, also select view for that module
                        const module = cb.dataset.module;
                        const viewCheckbox = document.querySelector(`.permission-checkbox[data-module="${module}"][data-ability="view"]`);
                        if (viewCheckbox) {
                            viewCheckbox.checked = true;
                        }
                    }
                }
            });

            // If view is being unchecked, uncheck all abilities for visible modules
            if (!isChecked && ability === 'view') {
                abilityCheckboxes.forEach(cb => {
                    const row = cb.closest('tr');
                    if (row.style.display !== 'none') {
                        const module = cb.dataset.module;
                        // Uncheck all abilities for this module
                        document.querySelectorAll(`.permission-checkbox[data-module="${module}"]`).forEach(moduleCheckbox => {
                            moduleCheckbox.checked = false;
                        });
                    }
                });
            }

            updateAllSelectAllCheckboxes();
        });
    });

    // Update "Select All" checkbox state when individual checkboxes change
    document.querySelectorAll('.permission-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const ability = this.dataset.ability;
            const module = this.dataset.module;
            const isChecked = this.checked;

            // If view is unchecked, uncheck all other abilities for this module
            if (!isChecked && ability === 'view') {
                document.querySelectorAll(`.permission-checkbox[data-module="${module}"]`).forEach(cb => {
                    if (cb.dataset.ability !== 'view') {
                        cb.checked = false;
                    }
                });
            }

            // If any ability other than view is checked, check view as well
            if (isChecked && ability !== 'view') {
                const viewCheckbox = document.querySelector(`.permission-checkbox[data-module="${module}"][data-ability="view"]`);
                if (viewCheckbox) {
                    viewCheckbox.checked = true;
                }
            }

            updateSelectAllCheckbox(ability);
        });
    });

    // Function to update "Select All" checkbox state
    function updateSelectAllCheckbox(ability) {
        const abilityCheckboxes = Array.from(document.querySelectorAll(`.permission-checkbox[data-ability="${ability}"]`))
            .filter(cb => cb.closest('tr').style.display !== 'none'); // Only visible checkboxes
        const selectAllCheckbox = document.querySelector(`.select-all-ability[data-ability="${ability}"]`);

        if (selectAllCheckbox && abilityCheckboxes.length > 0) {
            const allChecked = abilityCheckboxes.every(cb => cb.checked);
            const someChecked = abilityCheckboxes.some(cb => cb.checked);

            selectAllCheckbox.checked = allChecked;
            selectAllCheckbox.indeterminate = !allChecked && someChecked;
        }
    }

    // Function to update all "Select All" checkboxes
    function updateAllSelectAllCheckboxes() {
        document.querySelectorAll('.select-all-ability').forEach(checkbox => {
            const ability = checkbox.dataset.ability;
            updateSelectAllCheckbox(ability);
        });
    }

    // Initialize "Select All" checkboxes on page load
    updateAllSelectAllCheckboxes();

});
</script>
@endpush
