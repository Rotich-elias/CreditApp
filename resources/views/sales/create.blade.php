@extends('layouts.app')

@section('title', 'Record New Sale')

@section('content')
    <header class="header">
        <h1>Record New Sale</h1>
        <a href="{{ route('sales.index') }}" class="btn-secondary">Back to Sales List</a>
    </header>

    <form action="{{ route('sales.store') }}" method="POST" id="sale-form">
        @csrf
        <div class="form-container">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-group">
                <label for="user_id">Customer</label>
                <select name="user_id" id="user_id" required>
                    <option value="">Select a customer</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('user_id') == $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <hr class="form-divider">

            <h3>Parts</h3>
            <div class="table-container">
                <table class="content-table" id="parts-table">
                    <thead>
                        <tr>
                            <th>Part</th>
                            <th>Available Stock</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Part rows will be added here by JavaScript --}}
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" style="text-align: right; font-weight: bold;">Total:</td>
                            <td id="total-amount" style="font-weight: bold;">$0.00</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <button type="button" id="add-part-btn" class="btn-secondary" style="margin-top: 1rem;">Add Part</button>

            <div style="text-align: right; margin-top: 2rem;">
                <button type="submit" class="btn-primary">Record Sale</button>
            </div>
        </div>
    </form>

    <!-- Template for new part rows -->
    <template id="part-row-template">
        <tr>
            <td>
                <select name="parts[__INDEX__][part_id]" class="part-select" required>
                    <option value="">Select a part</option>
                    @foreach($parts as $part)
                        <option value="{{ $part->id }}" data-price="{{ $part->price }}" data-stock="{{ $part->stock }}">{{ $part->name }}</option>
                    @endforeach
                </select>
            </td>
            <td class="part-stock">-</td>
            <td class="part-price">$0.00</td>
            <td>
                <input type="number" name="parts[__INDEX__][quantity]" class="part-quantity" min="1" value="1" required style="width: 80px;">
            </td>
            <td class="part-subtotal">$0.00</td>
            <td>
                <button type="button" class="btn-danger remove-part-btn">Remove</button>
            </td>
        </tr>
    </template>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const addPartBtn = document.getElementById('add-part-btn');
    const partsTableBody = document.querySelector('#parts-table tbody');
    const partRowTemplate = document.getElementById('part-row-template');
    let partIndex = 0;

    function addPartRow() {
        const templateContent = partRowTemplate.innerHTML.replace(/__INDEX__/g, partIndex++);
        partsTableBody.insertAdjacentHTML('beforeend', templateContent);
        const newRow = partsTableBody.lastElementChild;
        attachRowEventListeners(newRow);
    }

    function attachRowEventListeners(row) {
        row.querySelector('.part-select').addEventListener('change', () => updateRowDetails(row));
        row.querySelector('.part-quantity').addEventListener('input', () => updateRowDetails(row));
        row.querySelector('.remove-part-btn').addEventListener('click', () => { row.remove(); updateTotalAmount(); });
    }

    function updateRowDetails(row) {
        const select = row.querySelector('.part-select');
        const option = select.options[select.selectedIndex];
        const quantity = parseInt(row.querySelector('.part-quantity').value, 10) || 0;
        const stock = parseInt(option.dataset.stock || 0, 10);
        const price = parseFloat(option.dataset.price || 0);

        row.querySelector('.part-stock').textContent = stock;
        row.querySelector('.part-price').textContent = `$${price.toFixed(2)}`;
        row.querySelector('.part-subtotal').textContent = `$${(price * quantity).toFixed(2)}`;
        row.querySelector('.part-quantity').max = stock;

        updateTotalAmount();
    }

    function updateTotalAmount() {
        let total = Array.from(document.querySelectorAll('#parts-table tbody tr')).reduce((sum, row) => {
            const subtotalText = row.querySelector('.part-subtotal').textContent;
            return sum + (parseFloat(subtotalText.replace('$', '')) || 0);
        }, 0);
        document.getElementById('total-amount').textContent = `$${total.toFixed(2)}`;
    }

    addPartBtn.addEventListener('click', addPartRow);
    partsTableBody.addEventListener('change', e => e.target.classList.contains('part-select') && updateRowDetails(e.target.closest('tr')));
    partsTableBody.addEventListener('input', e => e.target.classList.contains('part-quantity') && updateRowDetails(e.target.closest('tr')));

    // Add one row to start with
    addPartRow();
});
</script>
@endpush

@push('styles')
<style>
    .form-container { background: var(--white-color); padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    .form-group { margin-bottom: 1.5rem; }
    .form-group label { display: block; margin-bottom: 0.5rem; font-weight: bold; }
    .form-group input, .form-group select, .form-group textarea, .part-select, .part-quantity {
        width: 100%; padding: 0.75rem; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;
    }
    .form-divider { border: 0; border-top: 1px solid #eee; margin: 2rem 0; }
    .btn-primary { background-color: var(--primary-color); color: var(--white-color); padding: 0.75rem 1.5rem; text-decoration: none; border-radius: 5px; font-weight: bold; transition: background-color 0.3s; border: none; cursor: pointer; }
    .btn-primary:hover { background-color: #e65c00; }
    .btn-secondary { background-color: #6c757d; color: var(--white-color); padding: 0.6rem 1.2rem; text-decoration: none; border-radius: 5px; font-weight: bold; transition: background-color 0.3s; border: none; cursor: pointer; }
    .btn-secondary:hover { background-color: #5a6268; }
    .btn-danger { background-color: #dc3545; color: var(--white-color); padding: 0.4rem 0.8rem; text-decoration: none; border-radius: 5px; font-weight: bold; transition: background-color 0.3s; border: none; cursor: pointer; }
    .btn-danger:hover { background-color: #c82333; }
    .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
    .alert { padding: 1rem; margin-bottom: 1rem; border-radius: 5px; }
    .alert-danger { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    .alert-danger ul { margin: 0; padding-left: 1.5rem; }
</style>
@endpush