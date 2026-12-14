<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    public function index()
    {
        return view('admin.coupons.index', ['coupons' => Coupon::latest()->get()]);
    }

    public function create()
    {
        return view('admin.coupons.form', ['coupon' => new Coupon()]);
    }

    public function store(Request $request)
    {
        $data = $this->check($request);

        $this->save(new Coupon(), $data, $request);

        return redirect('/admin/coupons')->with('success', 'Coupon added');
    }

    public function edit($id)
    {
        return view('admin.coupons.form', ['coupon' => Coupon::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);
        $data = $this->check($request, $coupon);

        $this->save($coupon, $data, $request);

        return redirect('/admin/coupons')->with('success', 'Coupon updated');
    }

    public function destroy($id)
    {
        Coupon::findOrFail($id)->delete();

        return redirect('/admin/coupons')->with('success', 'Coupon deleted');
    }

    private function check(Request $request, ?Coupon $coupon = null)
    {
        // কোড সবসময় বড় হাতের অক্ষরে রাখি
        $request->merge(['code' => strtoupper(trim((string) $request->code))]);

        // শতাংশ হলে ১০০ এর বেশি হবে না
        $valueRule = ['required', 'numeric', 'min:0.01', $request->type == 'percent' ? 'max:100' : 'max:1000000'];

        $expiresRule = $request->filled('starts_at')
            ? 'nullable|date|after_or_equal:starts_at'
            : 'nullable|date';

        return $request->validate([
            'code' => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9_-]+$/', Rule::unique('coupons', 'code')->ignore($coupon?->id)],
            'type' => 'required|in:percent,fixed',
            'value' => $valueRule,
            'min_order' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'max_uses' => 'nullable|integer|min:1',
            'starts_at' => 'nullable|date',
            'expires_at' => $expiresRule,
        ], [
            'code.regex' => 'The code can have only letters, numbers, dash and underscore',
            'code.unique' => 'This code is already used',
            'value.max' => 'A percentage can not be more than 100',
            'expires_at.after_or_equal' => 'The end date must be on or after the start date',
        ]);
    }

    private function save(Coupon $coupon, array $data, Request $request)
    {
        $coupon->code = $data['code'];
        $coupon->type = $data['type'];
        $coupon->value = $data['value'];
        $coupon->min_order = $data['min_order'] ?? 0;
        $coupon->max_discount = $data['max_discount'] ?? null;
        $coupon->max_uses = $data['max_uses'] ?? null;
        $coupon->starts_at = $data['starts_at'] ?? null;
        $coupon->expires_at = $data['expires_at'] ?? null;
        $coupon->once_per_user = $request->boolean('once_per_user');
        $coupon->is_active = $request->boolean('is_active');
        $coupon->save();
    }
}
