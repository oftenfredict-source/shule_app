<div class="modal fade sx-bb-modal" id="blackBookActorsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Black Book</div>
                    <h5 class="modal-title"><i class="fas fa-users"></i> Actors</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <ul class="nav nav-tabs mb-3" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button type="button" class="nav-link active" id="bbActorTabListLink" data-toggle="tab" data-bs-toggle="tab" data-target="#bbActorTabList" data-bs-target="#bbActorTabList" role="tab">Current actors</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button type="button" class="nav-link" id="bbActorTabAddLink" data-toggle="tab" data-bs-toggle="tab" data-target="#bbActorTabAdd" data-bs-target="#bbActorTabAdd" role="tab">Add actor</button>
                    </li>
                </ul>

                <form id="blackBookActorForm">
                    <input type="hidden" id="bbActorEditId" value="">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="bbActorTabList" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm mb-0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Type</th>
                                            <th>Privileges</th>
                                            <th>Granted</th>
                                            <th width="120">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="bbActorsTableBody">
                                        @foreach($blackBookActors ?? [] as $i => $actor)
                                        <tr data-actor-id="{{ $actor['actorID'] }}">
                                            <td>{{ $i + 1 }}</td>
                                            <td><strong>{{ $actor['actor_name'] }}</strong></td>
                                            <td>{{ $actor['actor_type_label'] }}</td>
                                            <td class="small">{{ $actor['privileges_summary'] }}</td>
                                            <td class="small">{{ $actor['created_at'] }}<br><span class="text-muted">{{ $actor['granted_by'] }}</span></td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-secondary btn-edit-bb-actor" data-id="{{ $actor['actorID'] }}"><i class="fas fa-pen"></i></button>
                                                <button type="button" class="btn btn-sm btn-secondary btn-delete-bb-actor" data-id="{{ $actor['actorID'] }}" data-name="{{ $actor['actor_name'] }}"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="bbActorTabAdd" role="tabpanel">
                            <div id="bbActorEditBanner" class="alert alert-light border mb-3" style="display:none;"></div>
                            <div class="row mb-3" id="bbActorPersonFields">
                                <div class="col-md-4">
                                    <label>Person type</label>
                                    <select class="form-control bb-search-select" id="bbActorPersonType">
                                        <option value="">Search and select type...</option>
                                        <option value="teacher">Teacher</option>
                                        <option value="staff">Staff</option>
                                    </select>
                                </div>
                                <div class="col-md-8">
                                    <label>Select person</label>
                                    <select class="form-control bb-search-select" id="bbActorPersonSelect" disabled>
                                        <option value="">Select type first...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group mb-0">
                                <label>Privileges</label>
                                <div class="mb-2">
                                    <button type="button" class="btn btn-sm btn-secondary" id="bbActorSelectAllPriv">Select all (full access)</button>
                                    <button type="button" class="btn btn-sm btn-secondary" id="bbActorClearPriv">Clear all</button>
                                </div>
                                <div class="row" id="bbActorPrivilegeChecks">
                                    @foreach(\App\Models\BlackBookActor::privilegeLabels() as $key => $label)
                                    <div class="col-md-6">
                                        <div class="custom-control custom-checkbox mb-2">
                                            <input type="checkbox" class="custom-control-input bb-actor-privilege-check" id="bbActorPriv{{ $key }}" value="{{ $key }}">
                                            <label class="custom-control-label" for="bbActorPriv{{ $key }}">{{ $label }}</label>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer" id="bbActorModalFooter" style="display:none;">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
                <button type="submit" form="blackBookActorForm" class="btn btn-primary-custom" id="btnSaveBbActor">
                    <i class="fas fa-save"></i> Save actor access
                </button>
            </div>
        </div>
    </div>
</div>
