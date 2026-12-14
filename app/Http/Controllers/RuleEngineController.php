<?php

namespace App\Http\Controllers;

use App\Models\SubmissionRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RuleEngineController extends Controller
{
    public function index(): View
    {
        $rules = SubmissionRule::withCount('projects')->orderBy('id')->get();
        $artifactLabels = SubmissionRule::artifactTypeLabels();

        return view('rules.index', compact('rules', 'artifactLabels'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensureKaprog();
        $data = $this->validatedRule($request);
        $data['department_code'] = strtoupper($data['department_code']);

        SubmissionRule::create($data);

        return back()->with('status', "Aturan jurusan {$data['department_code']} berhasil ditambahkan.");
    }

    public function update(Request $request, SubmissionRule $rule): RedirectResponse
    {
        $this->ensureKaprog();
        $data = $this->validatedRule($request, $rule->id);
        $data['department_code'] = strtoupper($data['department_code']);

        $rule->update($data);

        return back()->with('status', "Rule Engine {$rule->department_code} diperbarui.");
    }

    public function destroy(SubmissionRule $rule): RedirectResponse
    {
        $this->ensureKaprog();
        if ($rule->projects()->exists()) {
            return back()->withErrors(['rule' => 'Aturan tidak bisa dihapus karena masih digunakan oleh proyek murid.']);
        }

        $rule->delete();

        return back()->with('status', 'Aturan jurusan dihapus.');
    }

    private function validatedRule(Request $request, ?int $ignoreId = null): array
    {
        $unique = 'unique:submission_rules,department_code'.($ignoreId ? ",{$ignoreId}" : '');

        $data = $request->validate([
            'department_code' => "required|string|max:16|{$unique}",
            'department_name' => 'required|string|max:120',
            'naming_pattern' => 'required|string|max:120',
            'max_video_mb' => 'required|integer|min:5|max:2048',
            'min_video_sec' => 'required|integer|min:10|max:1800',
            'max_video_sec' => 'required|integer|min:30|max:3600',
            'min_resolution_height' => 'required|integer|in:480,720,1080',
            'required_artifacts' => 'required|array|min:1',
            'required_artifacts.*' => 'string',
            'description' => 'nullable|string|max:1000',
        ]);

        $data['require_audio_track'] = $request->boolean('require_audio_track');
        $data['require_readme'] = $request->boolean('require_readme');
        $data['is_active'] = true;

        return $data;
    }

    private function ensureKaprog(): void
    {
        abort_unless(Auth::user()?->isKaprog(), 403, 'Hanya Kaprog yang dapat mengubah Dynamic Rule Engine.');
    }
}
