@extends('layouts.app')

@section('title', 'إدارة المستخدمين - Hot Line')

@section('content')
<style>
.admin-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}

.page-header {
  background: linear-gradient(135deg, #dc3545, #c82333);
  color: white;
  border-radius: 15px;
  padding: 30px;
  margin-bottom: 30px;
  text-align: center;
}

.page-header h1 {
  margin: 0 0 10px 0;
  font-size: 2.5rem;
  font-weight: 800;
}

.page-header p {
  margin: 0;
  font-size: 1.1rem;
  opacity: 0.9;
}

.filters {
  background: white;
  border-radius: 12px;
  padding: 25px;
  margin-bottom: 30px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  display: flex;
  gap: 20px;
  align-items: center;
  flex-wrap: wrap;
}

.filter-group {
  display: flex;
  align-items: center;
  gap: 10px;
}

.filter-group label {
  font-weight: 600;
  color: #333;
}

.filter-group select,
.filter-group input {
  padding: 10px 15px;
  border: 2px solid #e9ecef;
  border-radius: 8px;
  background: #f8f9fa;
  font-size: 14px;
  min-width: 150px;
}

.filter-group select:focus,
.filter-group input:focus {
  outline: none;
  border-color: #dc3545;
  background: white;
}

.users-table {
  background: white;
  border-radius: 12px;
  padding: 25px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  overflow-x: auto;
}

.table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
}

.table th,
.table td {
  padding: 15px;
  text-align: right;
  border-bottom: 1px solid #eee;
}

.table th {
  background: #f8f9fa;
  font-weight: 600;
  color: #333;
  position: sticky;
  top: 0;
}

.table tbody tr:hover {
  background: #f8f9fa;
}

.badge {
  padding: 4px 8px;
  border-radius: 12px;
  font-size: 0.8rem;
  font-weight: 600;
  text-transform: uppercase;
}

.badge-success {
  background: #d4edda;
  color: #155724;
}

.badge-warning {
  background: #fff3cd;
  color: #856404;
}

.badge-danger {
  background: #f8d7da;
  color: #721c24;
}

.badge-info {
  background: #d1ecf1;
  color: #0c5460;
}

.btn {
  padding: 8px 16px;
  border: none;
  border-radius: 6px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  text-decoration: none;
  display: inline-block;
  text-align: center;
}

.btn-sm {
  padding: 6px 12px;
  font-size: 12px;
}

.btn-primary {
  background: #007bff;
  color: white;
}

.btn-primary:hover {
  background: #0056b3;
}

.btn-warning {
  background: #ffc107;
  color: #212529;
}

.btn-warning:hover {
  background: #e0a800;
}

.btn-danger {
  background: #dc3545;
  color: white;
}

.btn-danger:hover {
  background: #c82333;
}

.btn-success {
  background: #28a745;
  color: white;
}

.btn-success:hover {
  background: #1e7e34;
}

.btn-secondary {
  background: #6c757d;
  color: white;
}

.btn-secondary:hover {
  background: #545b62;
}

.action-buttons {
  display: flex;
  gap: 5px;
  flex-wrap: wrap;
}

.pagination {
  display: flex;
  justify-content: center;
  margin-top: 30px;
}

.pagination a,
.pagination span {
  padding: 10px 15px;
  margin: 0 5px;
  border: 1px solid #ddd;
  border-radius: 8px;
  color: #333;
  text-decoration: none;
  transition: all 0.3s ease;
}

.pagination a:hover {
  background: #dc3545;
  color: white;
  border-color: #dc3545;
}

.pagination .active {
  background: #dc3545;
  color: white;
  border-color: #dc3545;
}

.empty-state {
  text-align: center;
  padding: 60px 20px;
  color: #666;
}

.empty-state i {
  font-size: 4rem;
  color: #ddd;
  margin-bottom: 20px;
}

@media (max-width: 768px) {
  .filters {
    flex-direction: column;
    align-items: stretch;
  }
  
  .filter-group {
    justify-content: space-between;
  }
  
  .action-buttons {
    flex-direction: column;
  }
}
</style>

<div class="admin-container">
  <div class="page-header">
    <h1>إدارة المستخدمين 👥</h1>
    <p>إدارة شاملة لجميع مستخدمي الموقع</p>
  </div>

  <!-- فلاتر البحث -->
  <div class="filters">
    <div class="filter-group">
      <label for="role">الدور:</label>
      <select id="role" onchange="filterUsers()">
        <option value="all" {{ request('role') === 'all' ? 'selected' : '' }}>جميع الأدوار</option>
        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>مدير</option>
        <option value="manager" {{ request('role') === 'manager' ? 'selected' : '' }}>مشرف</option>
        <option value="customer" {{ request('role') === 'customer' ? 'selected' : '' }}>عميل</option>
      </select>
    </div>
    
    <div class="filter-group">
      <label for="search">البحث:</label>
      <input type="text" id="search" placeholder="البحث بالاسم أو البريد الإلكتروني" value="{{ request('search') }}" onkeyup="searchUsers()">
    </div>
    
    <div class="filter-group">
      <button class="btn btn-secondary" onclick="clearFilters()">مسح الفلاتر</button>
    </div>
  </div>

  <!-- جدول المستخدمين -->
  <div class="users-table">
    @if($users->count() > 0)
      <table class="table">
        <thead>
          <tr>
            <th>الاسم</th>
            <th>البريد الإلكتروني</th>
            <th>الدور</th>
            <th>الحالة</th>
            <th>الطلبات</th>
            <th>السلات</th>
            <th>تاريخ التسجيل</th>
            <th>الإجراءات</th>
          </tr>
        </thead>
        <tbody>
          @foreach($users as $user)
            <tr>
              <td>
                <strong>{{ $user->name }}</strong>
                @if($user->id === Auth::id())
                  <span class="badge badge-info">أنت</span>
                @endif
              </td>
              <td>{{ $user->email }}</td>
              <td>
                <span class="badge badge-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'manager' ? 'warning' : 'info') }}">
                  {{ $user->role === 'admin' ? 'مدير' : ($user->role === 'manager' ? 'مشرف' : 'عميل') }}
                </span>
              </td>
              <td>
                <span class="badge badge-{{ $user->is_active ? 'success' : 'danger' }}">
                  {{ $user->is_active ? 'نشط' : 'معطل' }}
                </span>
              </td>
              <td>{{ $user->invoices_count }}</td>
              <td>{{ $user->carts_count }}</td>
              <td>{{ $user->created_at->format('Y-m-d') }}</td>
              <td>
                <div class="action-buttons">
                  @if($user->id !== Auth::id())
                    <button class="btn btn-sm btn-warning" onclick="changeRole({{ $user->id }}, '{{ $user->role }}')">
                      تغيير الدور
                    </button>
                    <button class="btn btn-sm btn-{{ $user->is_active ? 'danger' : 'success' }}" onclick="toggleStatus({{ $user->id }})">
                      {{ $user->is_active ? 'تعطيل' : 'تفعيل' }}
                    </button>
                  @else
                    <span class="badge badge-info">لا يمكن تعديل</span>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>

      <!-- Pagination -->
      <div class="pagination">
        {{ $users->links() }}
      </div>
    @else
      <div class="empty-state">
        <i class="fas fa-users"></i>
        <h3>لا توجد مستخدمين</h3>
        <p>لم يتم العثور على مستخدمين مطابقين للبحث</p>
      </div>
    @endif
  </div>
</div>

<!-- Modal تغيير الدور -->
<div id="roleModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
  <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 30px; border-radius: 12px; min-width: 300px;">
    <h3 style="margin-bottom: 20px;">تغيير دور المستخدم</h3>
    <form id="roleForm">
      <input type="hidden" id="userId" name="user_id">
      <div style="margin-bottom: 20px;">
        <label for="newRole">الدور الجديد:</label>
        <select id="newRole" name="role" style="width: 100%; padding: 10px; border: 2px solid #e9ecef; border-radius: 8px;">
          <option value="customer">عميل</option>
          <option value="manager">مشرف</option>
          <option value="admin">مدير</option>
        </select>
      </div>
      <div style="display: flex; gap: 10px; justify-content: flex-end;">
        <button type="button" class="btn btn-secondary" onclick="closeRoleModal()">إلغاء</button>
        <button type="submit" class="btn btn-primary">تأكيد</button>
      </div>
    </form>
  </div>
</div>

<script>
function filterUsers() {
  const role = document.getElementById('role').value;
  const search = document.getElementById('search').value;
  const url = new URL(window.location);
  url.searchParams.set('role', role);
  if (search) url.searchParams.set('search', search);
  window.location.href = url.toString();
}

function searchUsers() {
  const search = document.getElementById('search').value;
  const role = document.getElementById('role').value;
  const url = new URL(window.location);
  url.searchParams.set('search', search);
  url.searchParams.set('role', role);
  window.location.href = url.toString();
}

function clearFilters() {
  window.location.href = window.location.pathname;
}

function changeRole(userId, currentRole) {
  document.getElementById('userId').value = userId;
  document.getElementById('newRole').value = currentRole;
  document.getElementById('roleModal').style.display = 'block';
}

function closeRoleModal() {
  document.getElementById('roleModal').style.display = 'none';
}

function toggleStatus(userId) {
  if (confirm('هل أنت متأكد من تغيير حالة المستخدم؟')) {
    fetch(`/admin/users/${userId}/toggle-status`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json',
      },
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('حدث خطأ: ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('حدث خطأ في تغيير حالة المستخدم');
    });
  }
}

// معالجة form تغيير الدور
document.getElementById('roleForm').addEventListener('submit', function(e) {
  e.preventDefault();
  
  const userId = document.getElementById('userId').value;
  const newRole = document.getElementById('newRole').value;
  
  fetch(`/admin/users/${userId}/change-role`, {
    method: 'POST',
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({ role: newRole })
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      closeRoleModal();
      location.reload();
    } else {
      alert('حدث خطأ: ' + data.message);
    }
  })
  .catch(error => {
    console.error('Error:', error);
    alert('حدث خطأ في تغيير دور المستخدم');
  });
});

// إغلاق Modal عند النقر خارجه
document.getElementById('roleModal').addEventListener('click', function(e) {
  if (e.target === this) {
    closeRoleModal();
  }
});
</script>
@endsection