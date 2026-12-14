<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::latest()->paginate(10);

        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => ['nullable', 'string', 'max:20', 'unique:members,nim'],
            'registration_number' => ['nullable', 'string', 'max:50', 'unique:members,registration_number'],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:255', 'unique:members,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'cohort_year' => ['nullable', 'integer'],
        ]);

        $validated['membership_status'] = 'active';
        $validated['qr_token'] = Str::random(64);

        Member::create($validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'nim' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('members', 'nim')->ignore($member->id),
            ],
            'registration_number' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('members', 'registration_number')->ignore($member->id),
            ],
            'name' => ['required', 'string', 'max:150'],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('members', 'email')->ignore($member->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'cohort_year' => ['nullable', 'integer'],
        ]);

        $member->update($validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()
            ->route('members.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }

    public function kta(Member $member)
    {
        $verificationUrl = config('app.url') . '/verify/' . $member->qr_token;

        $qrCode = QrCode::format('svg')
            ->size(400)
            ->errorCorrection('M')
            ->margin(4)
            ->generate($verificationUrl);

        return view('members.kta', compact(
            'member',
            'qrCode',
            'verificationUrl'
        ));
    }

    public function verify($token)
    {
        $member = Member::where('qr_token', $token)->firstOrFail();

        return view('members.verify', compact('member'));
    }
}
