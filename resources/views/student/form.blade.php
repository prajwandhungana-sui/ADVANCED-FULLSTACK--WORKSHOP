<div class="form-grid">
    <div class="field">
        <label for="name">Full name</label>
        <input id="name" name="name" value="{{ old('name', $student->name ?? '') }}" placeholder="Student name" required>
    </div>
    <div class="field">
        <label for="email">Email address</label>
        <input id="email" type="email" name="email" value="{{ old('email', $student->email ?? '') }}" placeholder="student@example.com" required>
    </div>
    <div class="field">
        <label for="phone">Phone number</label>
        <input id="phone" name="phone" value="{{ old('phone', $student->phone ?? '') }}" placeholder="Phone number" required>
    </div>
    <div class="field">
        <label for="date_of_birth">Date of birth <span class="cell-secondary">Optional</span></label>
        <input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth', isset($student) ? $student->date_of_birth?->format('Y-m-d') : '') }}">
    </div>
    <div class="field field-span-2">
        <label for="address">Address <span class="cell-secondary">Optional</span></label>
        <textarea id="address" name="address" placeholder="Street, city, and region">{{ old('address', $student->address ?? '') }}</textarea>
    </div>
</div>
