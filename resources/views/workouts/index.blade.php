@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">운동 기록</h1>
        <a href="{{ route('workouts.create') }}"
           class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
            + 운동 기록 추가
        </a>
    </div>

    @if ($workouts->isEmpty())
        <div class="rounded-lg bg-white p-12 text-center shadow">
            <p class="text-gray-500 text-lg">아직 운동 기록이 없습니다.</p>
            <a href="{{ route('workouts.create') }}"
               class="mt-4 inline-block text-indigo-600 hover:underline">첫 번째 운동을 기록해보세요!</a>
        </div>
    @else
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">날짜</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">운동 종목</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">세트</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">무게(kg)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">메모</th>
                        <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">관리</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($workouts as $workout)
                        <tr class="hover:bg-gray-50">
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">{{ $workout->date->format('Y-m-d') }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900">{{ $workout->exercise }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">{{ $workout->sets }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900">{{ $workout->weight }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $workout->memo ?? '-' }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                <a href="{{ route('workouts.edit', $workout) }}"
                                   class="text-indigo-600 hover:underline">수정</a>
                                <form action="{{ route('workouts.destroy', $workout) }}" method="POST" class="inline ml-3">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline"
                                            onclick="return confirm('정말 삭제하시겠습니까?')">삭제</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
