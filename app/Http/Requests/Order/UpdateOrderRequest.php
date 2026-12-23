<?php
namespace App\Http\Requests\Order;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;
class UpdateOrderRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array
    {
        return [
            'type' => ['sometimes', 'in:dine_in,take_away,delivery'],
            'customer_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
            'table_number' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'items' => ['sometimes', 'array', 'min:1', 'max:50'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id', 'distinct'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'status' => ['prohibited'],
            'driver_id' => ['prohibited'],
            'user_id' => ['prohibited'],
            'order_number' => ['prohibited'],
            'total_price' => ['prohibited'],
        ];
    }
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $type = $this->input('type');
            if (!$type) return;
            if ($type === 'delivery') {
                foreach (['customer_name', 'phone', 'address'] as $field) {
                    if (!$this->filled($field)) $validator->errors()->add($field, "The {$field} field is required for delivery orders.");
                }
                if ($this->filled('table_number')) $validator->errors()->add('table_number', 'Table number is only for dine-in orders.');
            } elseif ($type === 'dine_in') {
                if (!$this->filled('table_number')) $validator->errors()->add('table_number', 'Table number is required for dine-in orders.');
                if ($this->filled('address')) $validator->errors()->add('address', 'Address is only for delivery orders.');
            } elseif ($type === 'take_away') {
                if ($this->filled('table_number')) $validator->errors()->add('table_number', 'Table number is only for dine-in orders.');
                if ($this->filled('address')) $validator->errors()->add('address', 'Address is only for delivery orders.');
            }
        });
    }
}
