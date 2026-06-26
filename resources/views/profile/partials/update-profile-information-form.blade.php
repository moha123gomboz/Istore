<section class="max-w-2xl mx-auto bg-white rounded-2xl border border-gray-100 p-6 shadow-sm text-right" dir="rtl">
    
    <header class="border-b border-gray-100 pb-4 mb-6">
        <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
            <i class="fas fa-user-edit text-[#74b727]"></i>
            {{ __('البيانات الشخصية') }}
        </h2>

        <p class="mt-1 text-xs font-medium text-gray-500">
            {{ __("قم بتحديث بيانات حسابك الشخصي وعنوان البريد الإلكتروني الخاص بك.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-xs font-bold text-gray-600 mb-1.5">{{ __('الاسم الكامل') }}</label>
            <input id="name" name="name" type="text" 
                   class="w-full bg-gray-50 border border-gray-200 rounded-xl p-2.5 text-sm outline-none focus:border-[#74b727] transition-all" 
                   value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
            <x-input-error class="mt-1.5 text-xs text-rose-500" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="block text-xs font-bold text-gray-600 mb-1.5">{{ __('البريد الإلكتروني') }}</label>
            <input id="email" name="email" type="email" 
                   class="w-full bg-gray-50 border border-gray-200 rounded-xl p-2.5 text-sm outline-none focus:border-[#74b727] transition-all" 
                   value="{{ old('email', $user->email) }}" required autocomplete="username" />
            <x-input-error class="mt-1.5 text-xs text-rose-500" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 p-3 bg-amber-50 border-r-4 border-amber-500 rounded-xl">
                    <p class="text-xs font-medium text-amber-800 flex items-center gap-2">
                        <i class="fas fa-exclamation-triangle"></i>
                        {{ __('عنوان بريدك الإلكتروني غير مؤكد حالياً.') }}

                        <button form="send-verification" class="underline text-xs font-bold text-amber-900 hover:text-amber-950 rounded-md focus:outline-none">
                            {{ __('اضغط هنا لإعادة إرسال رابط التفعيل.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-bold text-xs text-green-600 flex items-center gap-1">
                            <i class="fas fa-check-circle"></i>
                            {{ __('تم إرسال رابط تحقق جديد إلى بريدك الإلكتروني.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-2 border-t border-gray-50 mt-6">
            <button type="submit" class="bg-[#74b727] hover:bg-[#639c21] text-white font-bold px-6 py-2.5 rounded-xl text-sm flex items-center gap-2 transition-all shadow-sm">
                <i class="fas fa-save"></i> {{ __('حفظ التعديلات') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-xs font-bold text-emerald-600 flex items-center gap-1 bg-emerald-50 px-3 py-1.5 rounded-lg animate-fade-in"
                >
                    <i class="fas fa-check text-[0.7rem]"></i> {{ __('تم الحفظ بنجاح.') }}
                </p>
            @endif
        </div>
    </form>
</section>