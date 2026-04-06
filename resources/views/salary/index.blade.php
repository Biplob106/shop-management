@extends('layouts.app')

@section('title', 'বেতন পরিশোধ')
@section('page-title', 'বেতন পরিশোধ')

@section('content')

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>কর্মচারী</th>
                    <th>পদবি</th>
                    <th class="text-right">মোট মজুরি</th>
                    <th class="text-right">অগ্রিম নেওয়া</th>
                    <th class="text-right">অগ্রিম কাটা</th>
                    <th class="text-right">টিফিন</th>
                    <th class="text-right">বেতন দেওয়া</th>
                    <th class="text-right">বকেয়া</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                <tr>
                    <td class="font-medium">{{ $emp->name }}</td>
                    <td class="text-muted">{{ $emp->role_bangla }}</td>
                    <td class="text-right">৳{{ number_format($emp->total_wage ?? 0, 0) }}</td>
                    <td class="text-right text-warning">৳{{ number_format($emp->total_advance_taken ?? 0, 0) }}</td>
                    <td class="text-right text-danger">৳{{ number_format($emp->total_advance_deducted ?? 0, 0) }}</td>
                    <td class="text-right text-warning">৳{{ number_format($emp->total_tiffin ?? 0, 0) }}</td>
                    <td class="text-right">৳{{ number_format($emp->total_salary ?? 0, 0) }}</td>
                    <td class="text-right font-medium {{ $emp->due > 0 ? 'text-success' : 'text-muted' }}">
                        ৳{{ number_format($emp->due, 0) }}
                    </td>
                    <td>
                        <div class="flex gap-2">
                            @if($emp->due > 0)
                            <button class="btn btn-primary btn-sm"
                                onclick="openPayModal(
                                    {{ $emp->id }},
                                    '{{ $emp->name }}',
                                    {{ $emp->total_wage ?? 0 }},
                                    {{ $emp->total_salary ?? 0 }},
                                    {{ $emp->total_tiffin ?? 0 }},
                                    {{ $emp->due }},
                                    {{ $emp->total_advance_taken ?? 0 }},
                                    {{ $emp->total_advance_deducted ?? 0 }}
                                )">
                                বেতন দিন
                            </button>
                            @endif
                            <a href="{{ route('salary.history', $emp) }}"
                                class="btn btn-outline btn-sm">ইতিহাস</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted" style="padding:20px">
                        কোনো কর্মচারী নেই
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- বেতন মডাল --}}
<div id="payModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:999;align-items:center;justify-content:center">
    <div style="background:#fff;border-radius:12px;padding:24px;width:460px;max-width:95vw;max-height:90vh;overflow-y:auto">
        <h3 style="margin-bottom:16px;font-size:16px;font-weight:500" id="modalTitle">বেতন পরিশোধ</h3>
        <form method="POST" action="{{ route('salary.pay') }}">
            @csrf
            <input type="hidden" name="employee_id" id="modal_emp_id">

            {{-- তথ্য সারসংক্ষেপ --}}
            <div style="background:var(--gray-50);border-radius:8px;padding:12px;margin-bottom:16px;font-size:13px">
                <div class="flex justify-between" style="margin-bottom:6px">
                    <span class="text-muted">মোট মজুরি</span>
                    <span class="font-medium text-success" id="modal_total_wage">৳০</span>
                </div>
                <div class="flex justify-between" style="margin-bottom:6px">
                    <span class="text-muted">আগে দেওয়া বেতন</span>
                    <span class="font-medium" id="modal_paid_salary">৳০</span>
                </div>
                <div class="flex justify-between" style="margin-bottom:6px">
                    <span class="text-muted">টিফিন কর্তন</span>
                    <span class="font-medium text-danger" id="modal_tiffin">৳০</span>
                </div>
                <div class="flex justify-between" style="border-top:1px solid var(--gray-200);padding-top:6px">
                    <span class="font-medium">বকেয়া পাওনা</span>
                    <span class="font-medium text-success" id="modal_due">৳০</span>
                </div>
            </div>

            {{-- অগ্রিম তথ্য --}}
            <div style="background:var(--warning-light);border:1px solid #fde68a;border-radius:8px;padding:12px;margin-bottom:16px;font-size:13px">
                <div class="flex justify-between" style="margin-bottom:8px">
                    <span style="color:var(--warning)">মোট অগ্রিম নেওয়া</span>
                    <span class="font-medium" style="color:var(--warning)" id="modal_advance_total">৳০</span>
                </div>
                <div class="flex justify-between" style="margin-bottom:8px">
                    <span style="color:var(--warning)">আগে কাটা অগ্রিম</span>
                    <span class="font-medium" style="color:var(--warning)" id="modal_advance_deducted">৳০</span>
                </div>
                <div class="flex justify-between" style="border-top:1px solid #fde68a;padding-top:8px">
                    <span style="color:var(--warning);font-weight:500">বাকি অগ্রিম</span>
                    <span class="font-medium" style="color:var(--warning)" id="modal_advance_remaining">৳০</span>
                </div>
            </div>

            {{-- অগ্রিম কাটা --}}
            <div class="form-group">
                <div class="flex justify-between items-center" style="margin-bottom:5px">
                    <label class="form-label" style="margin-bottom:0">অগ্রিম কাটবেন? (ঐচ্ছিক)</label>
                    <button type="button" class="btn btn-outline btn-sm" onclick="fillMaxAdvance()">
                        সব কাটুন
                    </button>
                </div>
                <input type="number" name="advance_deduct" id="modal_advance_input"
                    class="form-control" value="0" min="0" placeholder="০"
                    oninput="updatePayable()">
                <span style="font-size:11px;color:var(--gray-400)">
                    ০ রাখলে অগ্রিম কাটা হবে না
                </span>
            </div>

            {{-- পরিশোধের পরিমাণ --}}
            <div class="form-group">
                <label class="form-label">পরিশোধের পরিমাণ (৳) *</label>
                <input type="number" name="amount" id="modal_amount"
                    class="form-control" required min="1" placeholder="৳">
                <span style="font-size:11px;color:var(--gray-400)" id="modal_payable_hint"></span>
            </div>

            <div class="form-group">
                <label class="form-label">তারিখ *</label>
                <input type="date" name="date" class="form-control"
                    value="{{ date('Y-m-d') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">নোট</label>
                <input type="text" name="note" class="form-control" placeholder="ঐচ্ছিক">
            </div>

            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary" style="flex:1">
                    বেতন পরিশোধ করুন
                </button>
                <button type="button" class="btn btn-outline" onclick="closeModal()">
                    বাতিল
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
let modalDue = 0;
let modalAdvanceRemaining = 0;

function openPayModal(id, name, totalWage, paidSalary, tiffin, due, advanceTotal, advanceDeducted) {
    modalDue = due;
    modalAdvanceRemaining = advanceTotal - advanceDeducted;

    // negative হলে 0 করো
    if (modalAdvanceRemaining < 0) modalAdvanceRemaining = 0;

    document.getElementById('payModal').style.display = 'flex';
    document.getElementById('modal_emp_id').value = id;
    document.getElementById('modalTitle').textContent = name + ' - বেতন পরিশোধ';

    document.getElementById('modal_total_wage').textContent        = '৳' + Math.round(totalWage).toLocaleString();
    document.getElementById('modal_paid_salary').textContent       = '৳' + Math.round(paidSalary).toLocaleString();
    document.getElementById('modal_tiffin').textContent            = '৳' + Math.round(tiffin).toLocaleString();
    document.getElementById('modal_due').textContent               = '৳' + Math.round(due).toLocaleString();
    document.getElementById('modal_advance_total').textContent     = '৳' + Math.round(advanceTotal).toLocaleString();
    document.getElementById('modal_advance_deducted').textContent  = '৳' + Math.round(advanceDeducted).toLocaleString();
    document.getElementById('modal_advance_remaining').textContent = '৳' + Math.round(modalAdvanceRemaining).toLocaleString();

    document.getElementById('modal_advance_input').value = 0;
    document.getElementById('modal_advance_input').max   = modalAdvanceRemaining;
    document.getElementById('modal_amount').value        = Math.round(due) > 0 ? Math.round(due) : 0;

    // অগ্রিম না থাকলে input disable
    if (modalAdvanceRemaining <= 0) {
        document.getElementById('modal_advance_input').disabled = true;
        document.getElementById('modal_advance_input').placeholder = 'অগ্রিম নেই';
    } else {
        document.getElementById('modal_advance_input').disabled = false;
        document.getElementById('modal_advance_input').placeholder = '০';
    }

    updatePayable();
}
function updatePayable() {
    const advanceCut = parseFloat(document.getElementById('modal_advance_input').value) || 0;

    if (advanceCut > modalAdvanceRemaining) {
        document.getElementById('modal_advance_input').value = modalAdvanceRemaining;
        return updatePayable();
    }

    const payable     = Math.round(modalDue - advanceCut);
    const finalAmount = payable > 0 ? payable : 0;

    document.getElementById('modal_amount').value = finalAmount;

    if (advanceCut > 0) {
        document.getElementById('modal_payable_hint').textContent =
            'বকেয়া ৳' + Math.round(modalDue).toLocaleString() +
            ' - অগ্রিম ৳' + Math.round(advanceCut).toLocaleString() +
            ' = ৳' + finalAmount.toLocaleString();
    } else {
        document.getElementById('modal_payable_hint').textContent = '';
    }
}

function fillMaxAdvance() {
    document.getElementById('modal_advance_input').value = modalAdvanceRemaining;
    updatePayable();
}

function closeModal() {
    document.getElementById('payModal').style.display = 'none';
}
</script>
@endpush

@endsection