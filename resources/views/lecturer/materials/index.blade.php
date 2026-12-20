@extends('layouts.portal')

@section('title', 'Course Materials — SmartStudent')
@section('page-title', 'Upload & Manage Course Materials')

@section('content')
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
        <h2 class="text-base font-bold text-slate-900">Upload Lecture Material</h2>
        <p class="mt-1 text-xs text-slate-500">Allowed formats: PDF, DOC, DOCX, PPT, PPTX, TXT, ZIP (Max 10 MB)</p>
        <form action="{{ route('lecturer.materials.store') }}" method="POST" enctype="multipart/form-data" class="mt-4 grid gap-3 sm:grid-cols-2">
            @csrf
            <select name="course_id" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="">Select Assigned Course</option>
                @foreach ($courses as $c)
                    <option value="{{ $c->id }}">{{ $c->code }} &mdash; {{ $c->title }}</option>
                @endforeach
            </select>
            <input name="title" type="text" placeholder="Material Title (e.g. Week 1 Lecture Slides)" required class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input name="description" type="text" placeholder="Short description (optional)" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
            <input name="file" type="file" required class="rounded-xl border border-slate-300 px-3 py-1.5 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-indigo-700">
            <button type="submit" class="sm:col-span-2 rounded-xl bg-indigo-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800">Upload Material</button>
        </form>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Course</th>
                    <th class="px-4 py-3">Title &amp; File</th>
                    <th class="px-4 py-3">Size</th>
                    <th class="px-4 py-3">Uploaded</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($materials as $mat)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs font-bold text-indigo-800">{{ $mat->course->code }}</td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-slate-900">{{ $mat->title }}</p>
                            <p class="text-xs text-slate-500">{{ $mat->file_name }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600">{{ $mat->formattedSize() }}</td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $mat->created_at->format('M d, Y') }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('files.material', $mat) }}" class="text-xs font-semibold text-indigo-700 hover:underline">Download</a>
                            <form action="{{ route('lecturer.materials.destroy', $mat) }}" method="POST" class="inline" onsubmit="return confirm('Delete this file?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">No materials uploaded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="border-t border-slate-200 px-4 py-3">{{ $materials->links() }}</div>
    </div>
@endsection
