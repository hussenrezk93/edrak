<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الدفع اليدوي - {{ $title }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $platformNameAr = $settings['platform_name_ar'] ?? 'إدراك';
        $platformNameEn = $settings['platform_name_en'] ?? 'Idraak';
        $vodafoneNumber = $settings['vodafone_number'] ?? '';
        $instapayHandle = $settings['instapay_handle'] ?? '';
        $whatsappNumber = $settings['whatsapp_number'] ?? '';
    @endphp

    <style>
        body {
            margin: 0;
            font-family: Tahoma, Arial, sans-serif;
            background: #f4f6fb;
            color: #111827;
        }

        .page {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 18px;
        }

        .brand {
            font-size: 22px;
            font-weight: 800;
            color: #111827;
            text-decoration: none;
        }

        .card {
            background: #fff;
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 10px 30px rgba(0,0,0,.08);
            margin-bottom: 20px;
        }

        h1, h2 {
            margin-top: 0;
        }

        .muted {
            color: #6b7280;
            line-height: 1.8;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-top: 20px;
        }

        .info-box {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 16px;
        }

        .label {
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .value {
            font-size: 18px;
            font-weight: 700;
            word-break: break-word;
        }

        .empty-value {
            color: #9ca3af;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: 700;
            margin-bottom: 8px;
        }

        input, select {
            width: 100%;
            box-sizing: border-box;
            padding: 13px 14px;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            font-size: 15px;
        }

        .btns {
            display: flex;
            gap: 12px;
            margin-top: 24px;
            flex-wrap: wrap;
        }

        .btn {
            border: 0;
            border-radius: 12px;
            padding: 13px 22px;
            cursor: pointer;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #16a34a;
            color: #fff;
        }

        .btn-primary:hover {
            background: #15803d;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #111827;
        }

        .alert {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            color: #9a3412;
            padding: 14px;
            border-radius: 12px;
            margin-top: 18px;
            line-height: 1.8;
        }

        .success-note {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            padding: 14px;
            border-radius: 12px;
            margin-top: 18px;
            line-height: 1.8;
        }

        .error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .steps {
            margin: 0;
            padding-right: 22px;
            line-height: 2;
        }

        @media (max-width: 700px) {
            .info-grid {
                grid-template-columns: 1fr;
            }

            .page {
                margin: 15px auto;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="page">

    <div class="topbar">
        <a class="brand" href="{{ route('home') }}">{{ $platformNameAr }}</a>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">رجوع للوحة التحكم</a>
    </div>

    <div class="card">
        <h1>الدفع اليدوي</h1>

        <p class="muted">
            أنت الآن تطلب شراء:
            <strong>{{ $title }}</strong>
        </p>

        <div class="info-grid">
            <div class="info-box">
                <div class="label">نوع المحتوى</div>
                <div class="value">{{ $type === 'course' ? 'كورس' : 'درس' }}</div>
            </div>

            <div class="info-box">
                <div class="label">السعر</div>
                <div class="value">{{ number_format($price, 2) }} ج.م</div>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>بيانات التحويل</h2>

        <div class="info-grid">
            <div class="info-box">
                <div class="label">Vodafone Cash</div>
                <div class="value" dir="ltr">
                    @if(!empty($vodafoneNumber))
                        {{ $vodafoneNumber }}
                    @else
                        <span class="empty-value">لم يتم الإضافة</span>
                    @endif
                </div>
            </div>

            <div class="info-box">
                <div class="label">InstaPay</div>
                <div class="value" dir="ltr">
                    @if(!empty($instapayHandle))
                        {{ $instapayHandle }}
                    @else
                        <span class="empty-value">لم يتم الإضافة</span>
                    @endif
                </div>
            </div>

            <div class="info-box">
                <div class="label">WhatsApp لإرسال صورة الإثبات</div>
                <div class="value" dir="ltr">
                    @if(!empty($whatsappNumber))
                        {{ $whatsappNumber }}
                    @else
                        <span class="empty-value">لم يتم الإضافة</span>
                    @endif
                </div>
            </div>
        </div>

        @if(!empty($settings['payment_instructions_ar']))
            <div class="alert">
                {!! nl2br(e($settings['payment_instructions_ar'])) !!}
            </div>
        @else
            <div class="alert">
                حوّل المبلغ على رقم فودافون كاش أو InstaPay، ثم اكتب رقم العملية بالأسفل.
                بعد إرسال الطلب سيتم فتح واتساب تلقائيًا لإرسال صورة إثبات التحويل.
            </div>
        @endif

        <div class="success-note">
            بعد إرسال الطلب، سيظهر عند الإدارة كطلب قيد المراجعة. المحتوى لن يفتح إلا بعد موافقة الأدمن.
        </div>
    </div>

    <div class="card">
        <h2>خطوات تأكيد الدفع</h2>

        <ol class="steps">
            <li>حوّل المبلغ المطلوب على بيانات الدفع الظاهرة بالأعلى.</li>
            <li>اكتب رقم العملية أو رقم المرجع.</li>
            <li>اضغط إرسال الطلب وفتح واتساب.</li>
            <li>سيتم فتح واتساب برسالة جاهزة فيها بيانات الطلب.</li>
            <li>ارسل صورة إثبات التحويل على الواتساب.</li>
            <li>بعد مراجعة الإدارة سيتم فتح المحتوى لك.</li>
        </ol>
    </div>

    <div class="card">
        <h2>إرسال طلب الدفع</h2>

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="error">{{ $error }}</div>
            @endforeach
        @endif

        <form method="POST" action="{{ $action }}">
            @csrf

            <div class="form-group">
                <label>طريقة الدفع</label>
                <select name="payment_method" required>
                    <option value="">اختر طريقة الدفع</option>
                    <option value="vodafone_cash" {{ old('payment_method') === 'vodafone_cash' ? 'selected' : '' }}>Vodafone Cash</option>
                    <option value="instapay" {{ old('payment_method') === 'instapay' ? 'selected' : '' }}>InstaPay</option>
                    <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>تحويل بنكي</option>
                    <option value="manual" {{ old('payment_method') === 'manual' ? 'selected' : '' }}>دفع يدوي آخر</option>
                </select>
            </div>

            <div class="form-group">
                <label>رقم العملية / المرجع</label>
                <input
                    type="text"
                    name="payment_reference"
                    value="{{ old('payment_reference') }}"
                    placeholder="مثال: 123456789"
                    dir="ltr"
                    required
                >
            </div>

            <div class="btns">
                <button type="submit" class="btn btn-primary">
                    إرسال الطلب وفتح واتساب
                </button>

                <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                    رجوع
                </a>
            </div>
        </form>
    </div>

</div>

</body>
</html>
