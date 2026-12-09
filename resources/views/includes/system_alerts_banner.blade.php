{{--
  Shared SuperAdmin system alerts banner for school corp layouts.
  Optional: $systemAlertUserType (Admin|Teacher|Staff|parent)
--}}
@php
    $systemAlertsBanner = collect();
    try {
        $alertSchoolID = \Illuminate\Support\Facades\Session::get('schoolID');
        $alertUserType = $systemAlertUserType
            ?? \Illuminate\Support\Facades\Session::get('user_type');

        // Normalize common session values
        if ($alertUserType === 'Parent') {
            $alertUserType = 'parent';
        }

        if ($alertSchoolID && $alertUserType) {
            $baseAlerts = \App\Models\SystemAlert::where('schoolID', $alertSchoolID)
                ->where(function ($q) use ($alertUserType) {
                    $q->where('target_user_type', $alertUserType)
                      ->orWhere('target_user_type', 'All');
                })
                ->where('is_active', 1)
                ->orderBy('id', 'desc')
                ->get();

            if ($alertUserType === 'Teacher') {
                $navRoleId = null;
                $navTeacherID = \Illuminate\Support\Facades\Session::get('teacherID');
                if ($navTeacherID) {
                    $navRoleId = (int) \Illuminate\Support\Facades\DB::table('role_user')
                        ->where('teacher_id', $navTeacherID)
                        ->value('role_id');
                }
                $systemAlertsBanner = $baseAlerts->filter(function ($a) use ($navRoleId) {
                    if ($a->target_user_type === 'All' || $a->applies_to_all) {
                        return true;
                    }
                    if (!$navRoleId) {
                        return false;
                    }
                    return (int) $a->target_role_id === (int) $navRoleId;
                })->values();
            } elseif ($alertUserType === 'Staff') {
                $navProfessionId = null;
                $navStaffID = \Illuminate\Support\Facades\Session::get('staffID');
                if ($navStaffID) {
                    $navStaff = \App\Models\OtherStaff::find($navStaffID);
                    if ($navStaff && $navStaff->profession_id) {
                        $navProfessionId = (int) $navStaff->profession_id;
                    }
                }
                $systemAlertsBanner = $baseAlerts->filter(function ($a) use ($navProfessionId) {
                    if ($a->target_user_type === 'All' || $a->applies_to_all) {
                        return true;
                    }
                    if (!$navProfessionId) {
                        return false;
                    }
                    return (int) $a->target_profession_id === (int) $navProfessionId;
                })->values();
            } else {
                $systemAlertsBanner = $baseAlerts;
            }
        }
    } catch (\Throwable $e) {
        $systemAlertsBanner = collect();
    }

    $alertIcons = [
        'info' => 'fa-info-circle',
        'warning' => 'fa-exclamation-triangle',
        'success' => 'fa-check-circle',
        'danger' => 'fa-times-circle',
    ];
@endphp

@if($systemAlertsBanner->count() > 0)
    <div class="sx-system-alerts-banner mb-3">
        @foreach($systemAlertsBanner as $a)
            @php
                $type = $a->alert_type ?: 'info';
                $icon = $alertIcons[$type] ?? 'fa-info-circle';
                $bg = $a->bg_color;
                $tc = $a->text_color;
                $w = $a->width;
                $style = '';
                if ($bg) $style .= 'background-color:' . $bg . ' !important;';
                if ($tc) $style .= 'color:' . $tc . ' !important;';
                if (!$bg && !$tc && in_array($type, ['danger', 'success', 'info'], true)) $style .= 'color:#ffffff !important;';
                if ($a->is_bold) $style .= 'font-weight:700;';
                if ($a->font_size) $style .= 'font-size:' . $a->font_size . ';';
                if ($w) $style .= 'width:' . $w . ';';
            @endphp
            <div class="alert alert-{{ $type }}" role="alert" style="margin-bottom: 8px; border-radius: 0; {!! $style !!}">
                @if($a->is_marquee)
                    <marquee behavior="scroll" direction="left" scrollamount="6" style="white-space:nowrap; width:100%;">{{ $a->message }}</marquee>
                @else
                    <i class="fa {{ $icon }}" style="margin-right: 8px;"></i>
                    {{ $a->message }}
                @endif
            </div>
        @endforeach
    </div>
@endif
