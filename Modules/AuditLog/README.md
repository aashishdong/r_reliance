# Audit Log Module

## Overview
The AuditLog module provides comprehensive tracking of all changes made to models in the application. It automatically logs create, update, and delete operations with full details including user information, old/new values, and request metadata.

## Features
- **Automatic Tracking**: Uses Laravel model events to automatically log changes
- **User Attribution**: Tracks which user made each change
- **Change History**: Stores both old and new values for updates
- **Request Context**: Captures IP address, user agent, and URL
- **Polymorphic Relations**: Works with any model in the application
- **Flexible Tagging**: Support for custom tags/categories

## Database Schema
```sql
- id: Primary key
- user_type: Polymorphic user type (e.g., 'Modules\Users\Models\User')
- user_id: ID of the user who made the change
- event: Type of event (created, updated, deleted)
- auditable_type: Model class name
- auditable_id: ID of the affected model
- old_values: JSON of previous values (for updates)
- new_values: JSON of new values
- url: Request URL
- ip_address: Client IP address
- user_agent: Browser/client information
- tags: Custom tags (JSON array)
- timestamps: created_at, updated_at
```

## Usage

### 1. Add Auditable Trait to Models
```php
use Modules\AuditLog\Traits\Auditable;

class Book extends Model
{
    use Auditable;
    
    // Your model code...
}
```

### 2. Automatic Logging
Once the trait is added, all changes are automatically logged:
```php
// This will create an audit log entry
$book = Book::create([
    'title' => 'New Book',
    'price' => 100
]);

// This will log the update with old and new values
$book->update(['price' => 150]);

// This will log the deletion
$book->delete();
```

### 3. Retrieve Audit History
```php
// Get all audit logs for a specific model
$logs = $book->auditLogs()->get();

// Get recent changes
$recentLogs = AuditLog::where('auditable_type', 'Modules\Books\Models\Book')
    ->latest()
    ->take(10)
    ->get();

// Get changes by a specific user
$userChanges = AuditLog::where('user_id', $userId)
    ->where('user_type', 'Modules\Users\Models\User')
    ->get();
```

### 4. View Audit Log Controller (Example)
```php
namespace Modules\AuditLog\Http\Controllers;

use Modules\AuditLog\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = AuditLog::with(['user', 'auditable'])
            ->latest()
            ->paginate(50);
            
        return view('auditlog::index', compact('logs'));
    }
    
    public function show($id)
    {
        $log = AuditLog::with(['user', 'auditable'])->findOrFail($id);
        return view('auditlog::show', compact('log'));
    }
}
```

## Models to Audit
Add the `Auditable` trait to these models:
- `Modules\Authors\Models\Author`
- `Modules\Books\Models\Book`
- `Modules\Distributors\Models\Distributor`
- `Modules\Locations\Models\Province`
- `Modules\Locations\Models\District`
- `Modules\Locations\Models\Muncipality`
- `Modules\Blogs\Models\Blog`
- `Modules\Videos\Models\Video`
- `Modules\Settings\Models\GeneralSetting`
- `Modules\Users\Models\User`

## Migration
Run the migration to create the audit_logs table:
```bash
php artisan migrate
```

## Customization
You can customize the audit behavior by overriding the `auditEvent` method in your model:
```php
protected function auditEvent(string $event)
{
    parent::auditEvent($event);
    
    // Add custom tags
    AuditLog::where('auditable_id', $this->id)
        ->latest()
        ->first()
        ->update(['tags' => ['important', 'reviewed']]);
}
```
