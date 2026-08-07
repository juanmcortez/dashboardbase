@php
    $demographics = $user->demographics;
    $address = $demographics?->address;
    $phone = $demographics?->phone;
@endphp

<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-8">
    @csrf
    @method('PATCH')

    <section class="space-y-4">
        <h2 class="text-lg font-medium">{{ __('Personal information') }}</h2>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-form.input name="first_name" :label="__('First name')" :value="$demographics?->first_name" required />
            <x-form.input name="middle_name" :label="__('Middle name')" :value="$demographics?->middle_name" />
            <x-form.input name="last_name" :label="__('Last name')" :value="$demographics?->last_name" required />
            <x-form.input name="birthdate" type="date" :label="__('Birthdate')" :value="$demographics?->birthdate?->format('Y-m-d')" required />
            <x-form.input name="gender" :label="__('Gender')" :value="$demographics?->gender" />
            <x-form.input name="education_level" :label="__('Education level')" :value="$demographics?->education_level" />
            <x-form.input name="social_security" :label="__('Social security')" :value="$demographics?->social_security" />
            <div>
                <label for="avatar" class="block text-sm font-medium mb-1">{{ __('Avatar') }}</label>
                <input
                    id="avatar"
                    name="avatar"
                    type="file"
                    accept="image/*"
                    class="w-full text-sm file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-[#1b1b18] file:text-white dark:file:bg-[#eeeeec] dark:file:text-[#1C1C1A]"
                >
                @error('avatar')
                    <p class="mt-1 text-sm text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    <section class="space-y-4">
        <h2 class="text-lg font-medium">{{ __('Address') }}</h2>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-form.input name="line1" :label="__('Address line 1')" :value="$address?->line1" required wrapper-class="sm:col-span-2" />
            <x-form.input name="line2" :label="__('Address line 2')" :value="$address?->line2" wrapper-class="sm:col-span-2" />
            <x-form.input name="city" :label="__('City')" :value="$address?->city" required />
            <x-form.input name="state" :label="__('State')" :value="$address?->state" required />
            <x-form.input name="postal_code" :label="__('Postal code')" :value="$address?->postal_code" required />
            <x-form.input name="country" :label="__('Country')" :value="$address?->country" required />
        </div>
    </section>

    <section class="space-y-4">
        <h2 class="text-lg font-medium">{{ __('Phone') }}</h2>

        <div class="grid gap-4 sm:grid-cols-3">
            <x-form.input name="country_code" :label="__('Country code')" :value="$phone?->country_code ?? '+1'" required />
            <x-form.input name="number" :label="__('Number')" :value="$phone?->number" required wrapper-class="sm:col-span-2" />
            <div>
                <label for="type" class="block text-sm font-medium mb-1">{{ __('Type') }}</label>
                <select
                    id="type"
                    name="type"
                    class="w-full rounded-md border border-[#e3e3e0] dark:border-[#3E3E3A] bg-white dark:bg-[#0a0a0a] px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#f53003]/30"
                >
                    @foreach (['mobile', 'home', 'work'] as $phoneType)
                        <option value="{{ $phoneType }}" @selected(old('type', $phone?->type ?? 'mobile') === $phoneType)>
                            {{ ucfirst($phoneType) }}
                        </option>
                    @endforeach
                </select>
                @error('type')
                    <p class="mt-1 text-sm text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    <button
        type="submit"
        class="rounded-md bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] px-4 py-2 text-sm font-medium hover:opacity-90 transition"
    >
        {{ __('Save details') }}
    </button>
</form>
