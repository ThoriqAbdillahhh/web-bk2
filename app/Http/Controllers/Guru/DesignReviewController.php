<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\DesignReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DesignReviewController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->hasRole('guru'), 403);

        return view('guru.reviews.index', [
            'aspects' => config('review.aspects'),
            'types' => config('review.types'),
            'choices' => config('survey.choices'),
            'reviews' => DesignReview::with('reviewer')->latest()->paginate(10),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasRole('guru'), 403);

        $rules = [
            'reviewer_type' => ['required', Rule::in(array_keys(config('review.types')))],
            'suggestion' => ['nullable', 'string', 'max:3000'],
        ];
        foreach (array_keys(config('review.aspects')) as $n) {
            $rules["ratings.{$n}"] = ['required', Rule::in(array_keys(config('survey.choices')))];
        }

        $data = $request->validate($rules);
        ksort($data['ratings']);

        $request->user()->designReviews()->create($data);

        return redirect()->route('guru.reviews.index')->with('success', 'Telaah tersimpan.');
    }

    public function destroy(Request $request, DesignReview $review): RedirectResponse
    {
        abort_unless($request->user()->hasRole('guru'), 403);
        abort_unless((int) $review->reviewer_id === (int) $request->user()->id, 403);

        $review->delete();

        return redirect()->route('guru.reviews.index')->with('success', 'Telaah dihapus.');
    }
}