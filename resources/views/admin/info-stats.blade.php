@extends('layouts.app')

@section('title', 'Edit Info Statistics')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white rounded-xl shadow">
    <h2 class="text-2xl font-bold mb-4">পরিসংখ্যান আপডেট করুন</h2>
    @if(session('success'))
        <div class="p-3 mb-4 text-green-700 bg-green-100 rounded">{{ session('success') }}</div>
    @endif
    <form method="POST" action="{{ route('admin.info-stats.update') }}">
        @csrf
        <div class="grid gap-4">
            <label class="block">
                <span class="text-gray-700">মোট জেলা</span>
                <input type="number" name="districts" value="{{ $stats['districts'] }}" class="mt-1 block w-full rounded border-gray-300" required>
            </label>
            <label class="block">
                <span class="text-gray-700">মোট উপজেলা</span>
                <input type="number" name="upazilas" value="{{ $stats['upazilas'] }}" class="mt-1 block w-full rounded border-gray-300" required>
            </label>
            <label class="block">
                <span class="text-gray-700">মোট ইউনিয়ন</span>
                <input type="number" name="unions" value="{{ $stats['unions'] }}" class="mt-1 block w-full rounded border-gray-300" required>
            </label>
            <label class="block">
                <span class="text-gray-700">মোট দর্শনীয় স্থান</span>
                <input type="number" name="attractions" value="{{ $stats['attractions'] }}" class="mt-1 block w-full rounded border-gray-300" required>
            </label>
            <button type="submit" class="mt-4 w-full bg-emerald-600 text-white py-2 rounded">আপডেট করুন</button>
        </div>
    </form>
</div>
@endsection
