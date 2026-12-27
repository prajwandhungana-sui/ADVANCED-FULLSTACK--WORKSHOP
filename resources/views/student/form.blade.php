<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700" for="name">Full name</label>
        <input class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-slate-900 outline-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="name" name="name" value="{{ old('name', $student->name ?? '') }}" placeholder="Student name" required>
    </div>
    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700" for="email">Email address</label>
        <input class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-slate-900 outline-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="email" type="email" name="email" value="{{ old('email', $student->email ?? '') }}" placeholder="student@example.com" required>
    </div>
    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700" for="phone">Phone number</label>
        <input class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-slate-900 outline-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="phone" name="phone" value="{{ old('phone', $student->phone ?? '') }}" placeholder="Phone number" required>
    </div>
    <div>
        <label class="mb-2 block text-sm font-medium text-slate-700" for="date_of_birth">Date of birth <span class="font-normal text-slate-400">Optional</span></label>
        <input class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-slate-900 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth', isset($student) ? $student->date_of_birth?->format('Y-m-d') : '') }}">
    </div>
    <div class="md:col-span-2">
        <label class="mb-2 block text-sm font-medium text-slate-700" for="address">Address <span class="font-normal text-slate-400">Optional</span></label>
        <textarea class="block min-h-28 w-full resize-y rounded-md border border-slate-300 bg-white px-3 py-2.5 text-slate-900 outline-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20" id="address" name="address" placeholder="Street, city, and region">{{ old('address', $student->address ?? '') }}</textarea>
    </div>
</div>
