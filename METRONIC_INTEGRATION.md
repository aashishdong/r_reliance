# Metronic Theme Integration Guide

## Overview
Metronic v8.2.6 theme has been integrated into the modular architecture for the admin panel.

## File Locations

### Assets
- **Path**: `public/assets/metronic/`
- **Contents**: CSS, JS, media, plugins
- **Usage**: `{{ asset('assets/metronic/css/style.bundle.css') }}`

### Layouts
- **Path**: `resources/views/metronic/`
- **Contents**: Mail templates and vendor layouts
- **Usage**: `@extends('metronic.layouts.master')`

### Theme Helpers
- **Path**: `Modules/Core/app/Helpers/_keenthemes/`
- **Contents**: Theme utility classes and functions

### Configuration
- **File**: `config/metronic.php`
- **Access**: `config('metronic.assets.path')`

## Usage in Backend Layouts

### Include Metronic Assets
```blade
{{-- In your layout file --}}
<link href="{{ asset('assets/metronic/plugins/global/plugins.bundle.css') }}" rel="stylesheet" />
<link href="{{ asset('assets/metronic/css/style.bundle.css') }}" rel="stylesheet" />

<script src="{{ asset('assets/metronic/plugins/global/plugins.bundle.js') }}"></script>
<script src="{{ asset('assets/metronic/js/scripts.bundle.js') }}"></script>
```

### Use Metronic Components
```blade
{{-- Card --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Title</h3>
    </div>
    <div class="card-body">
        Content
    </div>
</div>

{{-- Button --}}
<button class="btn btn-primary">Primary Button</button>

{{-- Table --}}
<table class="table table-row-bordered">
    <thead>
        <tr>
            <th>Column</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Data</td>
        </tr>
    </tbody>
</table>
```

## Updating Backend Layouts

To use Metronic in your admin panel:

1. **Update Master Layout** (`resources/views/layouts/backend_components/master.blade.php`):
   - Include Metronic CSS/JS bundles
   - Use Metronic HTML structure

2. **Module Views**: Keep using namespaced views
   - `view('users::admin.index')` still works
   - Just ensure layouts extend Metronic master

3. **Shared Components**: Available to all modules
   - Metronic components accessible everywhere
   - No namespace needed for theme assets

## Documentation
- **Official Docs**: https://preview.keenthemes.com/metronic8/laravel/docs/
- **Demo**: https://preview.keenthemes.com/metronic8/laravel/demo1/

## Notes
- Theme is for **admin panel only**
- Frontend (CMS) uses separate styling
- All modules can access Metronic components
- Assets are versioned (v8.2.6)
