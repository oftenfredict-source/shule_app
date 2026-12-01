@include('Admin.partials.student_id_card_helpers')
@foreach($people as $person)
    @include('Admin.partials.staff_id_card_item', ['person' => $person, 'kind' => $kind ?? 'teachers', 'school' => $school ?? null])
@endforeach
