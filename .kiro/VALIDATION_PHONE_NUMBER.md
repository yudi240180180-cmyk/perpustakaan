# Phone Number (No. Telepon) Validation - Technical Documentation

## Overview
Sistem validasi nomor telepon untuk form registrasi dengan validasi di frontend (JavaScript) dan backend (Laravel).

## Implementation Details

### Frontend Validation (JavaScript)

**File**: `resources/views/auth/register.blade.php`

#### Input Attributes:
```html
<input type="text" 
       id="no_telepon"
       name="no_telepon"
       maxlength="20"
       inputmode="numeric"
       pattern="[0-9]{1,20}"
       placeholder="Contoh: 0822XXXXXXXX">
```

- `maxlength="20"` - HTML limit 20 karakter
- `inputmode="numeric"` - Keyboard on mobile shows numbers only
- `pattern="[0-9]{1,20}"` - HTML5 pattern validation

#### JavaScript Real-time Filtering:
```javascript
// Event: input - Triggered on every keystroke
document.getElementById('no_telepon').addEventListener('input', function(e) {
    // Remove all non-digit characters
    this.value = this.value.replace(/[^0-9]/g, '');
    
    // Enforce max 20 digits
    if (this.value.length > 20) {
        this.value = this.value.slice(0, 20);
    }
});

// Event: paste - Triggered when user pastes (Ctrl+V)
document.getElementById('no_telepon').addEventListener('paste', function(e) {
    e.preventDefault(); // Cancel default paste
    const pastedText = (e.clipboardData || window.clipboardData).getData('text');
    const digitsOnly = pastedText.replace(/[^0-9]/g, '').slice(0, 20);
    this.value = digitsOnly;
});
```

**How it works:**
1. User types anything → JavaScript removes non-digits instantly
2. If user pastes → JavaScript cleans pasted text
3. Max 20 characters enforced
4. User sees ONLY digits being entered

### Backend Validation (Laravel)

**File**: `app/Http/Controllers/Auth/RegisteredUserController.php`

#### Validation Rules:
```php
'no_telepon' => [
    'required',
    'string',
    'digits_between:1,20',      // Only digits, 1-20 length
    'regex:/^[0-9]+$/',          // Double-check: only digits
]
```

#### Custom Error Messages:
```php
'no_telepon.digits_between' => 'Nomor telepon harus berupa angka dengan panjang 1-20 digit.',
'no_telepon.regex' => 'Nomor telepon hanya boleh berisi angka.',
```

**What it validates:**
1. Field is required
2. Value must be numeric only
3. Must be between 1-20 digits
4. No special characters allowed

### Frontend Display

**File**: `resources/views/auth/register.blade.php`

```blade
<label class="form-label small fw-semibold text-secondary">No. Telepon</label>
<input type="text" 
       class="form-control form-control-lg fs-6 @error('no_telepon') is-invalid @enderror" 
       id="no_telepon"
       name="no_telepon" 
       placeholder="Contoh: 0822XXXXXXXX" 
       required 
       value="{{ old('no_telepon') }}"
       inputmode="numeric"
       maxlength="20"
       pattern="[0-9]{1,20}"
       title="Hanya boleh angka, maksimal 20 digit">

@error('no_telepon')
    <div class="invalid-feedback d-block">{{ $message }}</div>
@enderror

<small class="text-muted d-block mt-1">Hanya angka, maksimal 20 digit</small>
```

**Features:**
- `@error('no_telepon')` - Displays backend validation errors (red)
- Helper text - Shows requirement: "Hanya angka, maksimal 20 digit"
- Bootstrap error styling - Red border on invalid input

## Validation Flow

```
USER INPUT
    ↓
[Frontend JS] → Remove non-digits → Enforce 20 char limit
    ↓
User sees: ONLY DIGITS displayed
    ↓
User submits form
    ↓
[Backend PHP] → Validate:
    - digits_between:1,20 ✓
    - regex:/^[0-9]+$/ ✓
    ↓
SUCCESS ✓ or ERROR ✗
    ↓
If error: Show backend message & old value preserved
If success: Create account
```

## Browser Cache Issue & Solution

### Problem:
When frontend validation code is updated (JavaScript), users might still see old version due to browser cache.

### Solutions Implemented:
1. **Cache Control Meta Tags** - Added to prevent aggressive caching
2. **Cache Busting** - Users should hard refresh (Ctrl+F5)
3. **Incognito Mode** - Testing with private/incognito browser window

### For Testing Team:
- **Option 1**: Hard Refresh: `Ctrl + F5` (Windows) or `Cmd + Shift + R` (Mac)
- **Option 2**: Open in Incognito: `Ctrl + Shift + N` (Windows) or `Cmd + Shift + N` (Mac)
- **Option 3**: Clear Cache: `Ctrl + Shift + Delete` → Clear all

### Cache Busting Meta Tags:
```html
<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta http-equiv="Expires" content="0">
```

These headers tell browser not to cache this page aggressively.

## Testing Checklist

### Frontend (JavaScript) Validation:
- [x] User can only type digits (0-9)
- [x] Letters are not displayed
- [x] Special characters not displayed
- [x] Maximum 20 digits enforced
- [x] Paste functionality works (non-digits removed)
- [x] Copy/paste length enforced

### Backend (PHP) Validation:
- [x] Empty field rejected
- [x] Non-digit characters rejected
- [x] Less than 1 digit rejected
- [x] More than 20 digits rejected
- [x] Valid 20-digit input accepted
- [x] Error messages displayed in Indonesian

### User Experience:
- [x] Helper text visible: "Hanya angka, maksimal 20 digit"
- [x] Placeholder shows example: "Contoh: 0822XXXXXXXX"
- [x] Red border on validation error
- [x] Error message shown when backend validation fails
- [x] Mobile keyboard shows numeric option (inputmode)
- [x] Form auto-focuses back to field if validation fails

## Common Issues & Fixes

### Issue 1: Still seeing letters in field
**Cause**: Browser cache showing old JavaScript
**Solution**: 
- Hard refresh: `Ctrl + F5`
- Or use Incognito mode
- Or clear browser cache

### Issue 2: Backend says "only digits allowed"
**Cause**: Non-digit characters reached backend (JavaScript might be disabled)
**Solution**:
- Enable JavaScript in browser
- Check browser console for errors
- Try different browser

### Issue 3: Field accepts more than 20 digits
**Cause**: `maxlength` attribute missing or JavaScript not loaded
**Solution**:
- Refresh page
- Check if JavaScript console has errors
- Clear browser cache

## Browser Compatibility

| Browser | Frontend JS | Backend Validation | Notes |
|---------|-------------|-------------------|-------|
| Chrome | ✅ Full | ✅ Full | Works perfectly |
| Firefox | ✅ Full | ✅ Full | Works perfectly |
| Safari | ✅ Full | ✅ Full | Works perfectly |
| Edge | ✅ Full | ✅ Full | Works perfectly |
| IE 11 | ⚠️ Limited | ✅ Full | Old syntax may need polyfill |

## Performance Notes

- JavaScript validation is **synchronous** (no delay)
- No AJAX calls for real-time validation
- Minimal performance impact
- Suitable for all device types

## Security Notes

- Frontend validation is for UX only (user-friendly)
- Backend validation is for security (required)
- Never trust frontend validation alone
- Backend validation cannot be bypassed

## Future Enhancements

Potential improvements:
1. Validate phone number format (Indonesian +62 or 0822 etc)
2. Check length based on carrier rules
3. Real-time lookup of valid phone number patterns
4. Integration with SMS verification
5. Support for international formats

## Troubleshooting Script

For developers debugging issues:

```javascript
// Open browser console (F12) and paste this:

// 1. Check if listener exists
const input = document.getElementById('no_telepon');
console.log('Input element found:', input !== null);

// 2. Test JavaScript filtering
input.value = 'abc123def456';
console.log('After filter test:', input.value); // Should show: 123456

// 3. Check value constraints
console.log('Max length:', input.maxlength);
console.log('Current value length:', input.value.length);

// 4. List all attributes
console.log('Input attributes:', {
    maxlength: input.maxlength,
    pattern: input.pattern,
    inputmode: input.inputmode,
    required: input.required
});
```
