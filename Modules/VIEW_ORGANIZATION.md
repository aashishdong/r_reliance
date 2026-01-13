# View Organization - Hybrid Approach

## Structure

### Module-Specific Views (Moved to Modules)
- **Users Module** (`Modules/Users/resources/views/`)
  - `auth/` - Authentication views (login, register, etc.)
  - `profile/` - User profile views
  - Access via: `view('users::auth.login')`, `view('users::profile.edit')`

- **CMS Module** (`Modules/CMS/resources/views/`)
  - `website/` - Frontend website views
  - Access via: `view('cms::website.index')`, `view('cms::website.about')`

### Shared Resources (Remain in Root)
- **Layouts** (`resources/views/layouts/`)
  - `app.blade.php` - Main app layout
  - `guest.blade.php` - Guest layout
  - `navigation.blade.php` - Navigation component
  - `backend_components/` - Admin panel layouts
  - Access via: `@extends('layouts.app')`

- **Components** (`resources/views/components/`)
  - Shared Blade components
  - Access via: `<x-component-name />`

- **Root Views** (`resources/views/`)
  - `dashboard.blade.php`
  - `index.blade.php`
  - `welcome.blade.php`

## Usage Examples

### In Controllers
```php
// Users module views
return view('users::profile.edit', ['user' => $user]);
return view('users::auth.login');

// CMS module views
return view('cms::website.index', ['data' => $data]);
return view('cms::website.about');

// Shared layouts (no namespace)
return view('dashboard');
```

### In Blade Templates
```blade
{{-- Extend shared layouts --}}
@extends('layouts.app')
@extends('layouts.backend_components.master')

{{-- Include module views --}}
@include('users::profile.partials.form')
@include('cms::website.components.header')

{{-- Use shared components --}}
<x-alert type="success" />
```

## Benefits
1. **Modularity**: Module-specific views are encapsulated
2. **Reusability**: Shared layouts/components accessible to all modules
3. **Maintainability**: Clear separation of concerns
4. **Flexibility**: Easy to move or refactor individual modules
