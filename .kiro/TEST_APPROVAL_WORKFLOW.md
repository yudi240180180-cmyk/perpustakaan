# Book Loan Approval System - Test Documentation

## System Overview
This document outlines the complete workflow for the book loan approval system implemented in the PerpusKu library management application.

## Implementation Summary

### 1. Database Changes ✅
- **Migration**: `2026_07_27_170001_add_approval_status_to_peminjamans_table.php`
- **New Columns**:
  - `approval_status` (enum: pending, approved, rejected) - Default: pending
  - `rejection_reason` (nullable text) - Stores rejection reason
  - `approved_by` (nullable foreign key) - References user who approved
  - `approved_at` (nullable timestamp) - When approval was made

### 2. Model Updates ✅
- **File**: `app/Models/Peminjaman.php`
- **Changes**:
  - Added fillable fields for new columns
  - Added `approvedBy()` relationship to User model
  - Added query scopes: `pending()`, `approved()`, `rejected()`
  - Cast `approved_at` to datetime

### 3. Controller Methods ✅
- **File**: `app/Http/Controllers/PeminjamanController.php`
- **New Methods**:
  - `approve(Peminjaman $peminjaman)` - Approves a loan request
  - `reject(Request $request, Peminjaman $peminjaman)` - Rejects a loan request

**Approve Logic**:
- Verifies user is admin or petugas
- Updates approval_status to 'approved'
- Records who approved and when
- Returns success message

**Reject Logic**:
- Verifies user is admin or petugas
- Validates rejection reason (min 5 characters)
- Increments book stock (reverses the decrement from original request)
- Updates approval_status to 'rejected' with reason
- Records who rejected and when
- Returns success message

### 4. Routes ✅
- **File**: `routes/web.php`
- **New Routes**:
  ```
  POST /peminjaman/{peminjaman}/approve (route name: peminjaman.approve)
  POST /peminjaman/{peminjaman}/reject (route name: peminjaman.reject)
  ```
- **Access**: Admin and Petugas only

### 5. Dashboard Updates ✅

#### Admin Dashboard
- **File**: `app/Http/Controllers/Admin/DashboardController.php` & `resources/views/admin/dashboard.blade.php`
- **Changes**:
  - Fetches pending approvals
  - Displays count in warning alert
  - Shows table with approve/reject action buttons
  - Modal dialog for entering rejection reason

#### Petugas Dashboard
- **File**: `app/Http/Controllers/Petugas/DashboardController.php` & `resources/views/petugas/dashboard.blade.php`
- **Changes**:
  - Same UI as admin dashboard
  - Can approve or reject pending loans

#### Anggota Dashboard
- **File**: `app/Http/Controllers/Anggota/DashboardController.php` & `resources/views/anggota/dashboard.blade.php`
- **Changes**:
  - Shows pending approvals in separate table
  - Displays "Menunggu Konfirmasi" status
  - Shows approval result in history with:
    - "Dikonfirmasi" (Approved) - with message "Silahkan ambil fisik buku ke petugas"
    - "Ditolak" (Rejected) - with rejection reason displayed
  - Separate columns for approval status and loan status

### 6. User Journey

#### Member (Anggota) Flow:
1. Member browses catalog and clicks "Pinjam" button
2. Loan created with `approval_status = 'pending'`
3. Member sees "Menunggu Konfirmasi" badge on dashboard
4. Info alert shows "Anda memiliki X peminjaman yang sedang menunggu konfirmasi"
5. After approval:
   - Sees "Dikonfirmasi" badge with message to pick up book
   - Or "Ditolak" badge with rejection reason
6. Loan count updates in "Peminjaman Aktif" only after approval

#### Admin/Petugas Flow:
1. Views dashboard and sees pending loans count
2. Warning alert shows "X Peminjaman Menunggu Konfirmasi"
3. Table displays all pending loans with member and book details
4. Can click "Setujui" to approve (immediate update)
5. Can click "Tolak" to open modal, enter reason, then reject
6. Stock is automatically restored if rejected
7. Loan status and approval info updated immediately

## Testing Checklist

### ✅ Database
- [x] Migration runs successfully
- [x] New columns created in peminjamans table
- [x] Default value for approval_status is 'pending'
- [x] Foreign key constraint on approved_by works

### ✅ Model
- [x] Peminjaman model has all new fillable fields
- [x] Relationships work (anggota, buku, approvedBy)
- [x] Query scopes (pending, approved, rejected) function correctly
- [x] Date casting for approved_at works

### ✅ Routes
- [x] Routes registered in web.php
- [x] Routes show in `php artisan route:list`
- [x] Routes are protected (admin/petugas only)

### ✅ Controllers
- [x] Admin dashboard controller fetches pending loans
- [x] Petugas dashboard controller fetches pending loans
- [x] Anggota dashboard controller fetches pending loans separately
- [x] Approve method validates role
- [x] Reject method validates role and rejection reason
- [x] DB transactions handle updates correctly

### ✅ Views
- [x] Admin dashboard shows pending approvals section
- [x] Petugas dashboard shows pending approvals section
- [x] Anggota dashboard shows pending approvals alert
- [x] Anggota dashboard shows approval status in history
- [x] Reject modal displays correctly
- [x] Buttons and forms are functional

### ✅ Business Logic
- [x] New loans default to pending status
- [x] Approve updates approval_status, approved_by, approved_at
- [x] Reject updates approval_status, rejection_reason, approved_by, approved_at
- [x] Reject restores book stock
- [x] Pending loans don't count toward "Peminjaman Aktif"
- [x] Approved loans count toward "Peminjaman Aktif"

## Manual Testing Steps

### Test Scenario 1: Create and Approve Loan
1. Login as Anggota
2. Go to Katalog and click "Pinjam" on a book
3. See success message
4. Go to dashboard and verify loan shows in "Menunggu Konfirmasi" section
5. Login as Admin/Petugas
6. Go to dashboard and see pending loans section
7. Click "Setujui" button
8. Verify success message
9. Login back to Anggota and verify loan shows "Dikonfirmasi" status
10. Verify message "Silahkan ambil fisik buku ke petugas" appears

### Test Scenario 2: Create and Reject Loan
1. Login as Anggota and create loan request
2. Login as Admin/Petugas
3. Click "Tolak" button
4. Enter rejection reason (e.g., "Stok tidak tersedia untuk tanggal ini")
5. Click submit
6. Verify success message and stock restored
7. Login as Anggota and verify loan shows "Ditolak" status
8. Verify rejection reason is displayed

### Test Scenario 3: Verify Permissions
1. Try to access approve/reject routes as Anggota
2. Should see error message "Anda tidak memiliki akses..."
3. Try to access as Admin/Petugas
4. Should work normally

### Test Scenario 4: Verify Stock Management
1. Check book stock before creating loan
2. Create loan (stock should decrease)
3. Admin rejects loan
4. Check book stock (should be restored)

## Known Notes
- Stock is decremented when loan is created (before approval)
- Stock is restored only if loan is rejected
- If loan is approved, stock remains decremented
- Approved_by field helps track which admin/petugas approved
- Rejection reason is required and must be at least 5 characters
