@extends('layouts.admin')

@section('title', 'Messages')

@section('content')

    <h1 class="h4 fw-bold mb-4">Messages</h1>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:20px"></th>
                        <th>From</th>
                        <th>Subject</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($messages as $message)
                        <tr class="{{ $message->is_read ? '' : 'fw-bold' }}">
                            <td>
                                @if (!$message->is_read)
                                    <span class="d-inline-block rounded-circle bg-primary"
                                        style="width:10px;height:10px"></span>
                                @endif
                            </td>
                            <td>
                                {{ $message->name }}<br>
                                <small class="text-muted fw-normal">{{ $message->email }}</small>
                            </td>
                            <td>{{ $message->subject }}</td>
                            <td class="fw-normal">{{ $message->created_at->format('d M Y, h:i A') }}</td>
                            <td>
                                <div class="d-flex gap-1 justify-content-end">
                                    <a href="{{ url('/admin/messages/' . $message->id) }}"
                                        class="btn btn-sm btn-outline-primary">Open</a>
                                    <form action="{{ url('/admin/messages/' . $message->id . '/delete') }}" method="POST"
                                        onsubmit="return confirm('Delete this message?')">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">No messages yet</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $messages->links() }}
    </div>

@endsection
