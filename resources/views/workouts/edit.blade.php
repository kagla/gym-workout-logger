@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">운동 기록 수정</h1>
    </div>

    <div class="rounded-lg bg-white p-6 shadow">
        <form action="{{ route('workouts.update', $workout) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700">날짜</label>
                    <input type="date" name="date" id="date" value="{{ old('date', $workout->date->format('Y-m-d')) }}"
                           class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="exercise" class="block text-sm font-medium text-gray-700">운동 종목</label>
                    <input type="text" name="exercise" id="exercise" value="{{ old('exercise', $workout->exercise) }}"
                           placeholder="예: 벤치프레스, 스쿼트"
                           class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('exercise')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="sets" class="block text-sm font-medium text-gray-700">세트 수</label>
                    <input type="number" name="sets" id="sets" value="{{ old('sets', $workout->sets) }}" min="1"
                           placeholder="예: 5"
                           class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('sets')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="weight" class="block text-sm font-medium text-gray-700">무게 (kg)</label>
                    <input type="number" name="weight" id="weight" value="{{ old('weight', $workout->weight) }}" min="0" step="0.5"
                           placeholder="예: 60.0"
                           class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('weight')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="memo" class="block text-sm font-medium text-gray-700">메모</label>
                    <textarea name="memo" id="memo" rows="3"
                              placeholder="오늘 운동에 대한 메모를 남겨보세요"
                              class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('memo', $workout->memo) }}</textarea>
                    @error('memo')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex items-center gap-4">
                <button type="submit"
                        class="rounded-lg bg-indigo-600 px-6 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                    수정
                </button>
                <a href="{{ route('workouts.index') }}"
                   class="rounded-lg border border-gray-300 bg-white px-6 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    취소
                </a>
            </div>
        </form>
    </div>
@endsection
