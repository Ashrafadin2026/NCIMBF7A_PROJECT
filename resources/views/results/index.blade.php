<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Team Assessment Results</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            @forelse ($assessments as $assessment)
                <section class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-bold">{{ $assessment->project->title }}</h3>
                            <p class="text-sm text-gray-600">{{ $assessment->team->name }} · Published {{ $assessment->published_at?->format('Y-m-d') }}</p>
                        </div>
                        <div class="text-2xl font-bold">{{ $assessment->total() }} / 50</div>
                    </div>

                    <div class="mt-6 space-y-4">
                        @foreach ($assessment->rubric_snapshot as $criterion)
                            @php
                                $score = $assessment->scores->firstWhere('rubric_criterion_id', $criterion['id']);
                            @endphp
                            <article class="border-t pt-4">
                                <div class="flex items-start justify-between gap-4">
                                    <h4 class="font-semibold">{{ $criterion['position'] }}. {{ $criterion['title'] }}</h4>
                                    <strong>{{ $score?->score ?? '-' }} / 5</strong>
                                </div>
                                @if ($score?->feedback)
                                    <p class="mt-2 text-sm text-gray-700">{{ $score->feedback }}</p>
                                @endif
                            </article>
                        @endforeach
                    </div>

                    @if ($assessment->overall_comment)
                        <div class="mt-6 rounded bg-gray-50 p-4">
                            <h4 class="font-semibold">Overall feedback</h4>
                            <p class="mt-1 text-sm text-gray-700">{{ $assessment->overall_comment }}</p>
                        </div>
                    @endif
                </section>
            @empty
                <div class="rounded-lg border border-gray-200 bg-white p-8 text-center text-gray-600">
                    No published assessments are available to you.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
