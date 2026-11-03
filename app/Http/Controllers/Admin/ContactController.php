<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ContactController extends Controller
{
    /** GET /admin/messages */
    public function index(Request $request): View
    {
        $text = fn (string $key): string => is_string($value = $request->query($key)) ? trim($value) : '';

        $search = Str::limit($text('search'), 60, '');
        $status = in_array($text('status'), ['unread', 'read'], true) ? $text('status') : null;

        $messages = Contact::query()
            ->when($search !== '', function ($q) use ($search) {
                $like = '%' . addcslashes($search, '%_\\') . '%';

                $q->where(function ($q) use ($like) {
                    $q->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('phone', 'like', $like)
                        ->orWhere('subject', 'like', $like)
                        ->orWhere('message', 'like', $like);
                });
            })
            ->when($status === 'unread', fn ($q) => $q->where('is_read', false))
            ->when($status === 'read', fn ($q) => $q->where('is_read', true))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $summary = [
            'total' => Contact::count(),
            'unread' => Contact::where('is_read', false)->count(),
        ];

        return view('admin.contacts.index', compact('messages', 'summary', 'search', 'status'));
    }

    /** GET /admin/messages/{contact} : opening a message marks it as read */
    public function show(Contact $contact): View
    {
        if (! $contact->is_read) {
            $contact->update(['is_read' => true]);
        }

        return view('admin.contacts.show', compact('contact'));
    }

    /** PATCH /admin/messages/{contact}/toggle  { value }  (switch in the list, or the button on the message page) */
    public function toggle(Request $request, Contact $contact): JsonResponse|RedirectResponse
    {
        $contact->update(['is_read' => $request->boolean('value')]);

        $message = $contact->is_read ? 'The message was marked as read.' : 'The message was marked as unread.';

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'value' => (bool) $contact->is_read, 'message' => $message]);
        }

        return redirect()->route('admin.contacts.index')->with('success', $message);
    }

    /** DELETE /admin/messages/{contact} */
    public function destroy(Contact $contact): RedirectResponse
    {
        $contact->delete();

        return redirect()->route('admin.contacts.index')->with('success', 'The message was deleted.');
    }
}