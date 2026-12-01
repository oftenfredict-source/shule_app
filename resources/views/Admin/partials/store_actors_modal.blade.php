<div class="modal fade store-modal store-actors-modal" id="inventoryActorsModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <div>
                    <div class="sx-reg-kicker">Store</div>
                    <h5 class="modal-title"><i class="fa fa-users"></i> Inventory Actors</h5>
                </div>
                <button type="button" class="btn-close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body store-actors-modal-body">
                <ul class="nav nav-tabs mb-3" id="actorModalTabs">
                    <li class="nav-item"><a class="nav-link active" data-toggle="tab" data-bs-toggle="tab" href="#actorTabList">Current Actors</a></li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab" data-bs-toggle="tab" href="#actorTabAdd" id="actorTabAddLink">Add Actor</a></li>
                </ul>

                <form id="inventoryActorForm">
                    <input type="hidden" id="actorEditId" value="">

                    {{-- Person fields outside scroll so Select2 stays usable --}}
                    <div id="actorPersonFieldsStrip" class="store-actors-person-strip store-form-step" style="display:none;">
                        <div class="store-form-step-head">
                            <span class="store-step-num">0</span>
                            <div>
                                <p class="store-step-title">Select person</p>
                                <p class="store-step-hint">Choose Teacher or Staff, then search the person to assign.</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 form-group mb-2">
                                <label class="font-weight-bold">Person Type <span class="text-danger">*</span></label>
                                <select class="form-control actor-form-select" id="actorPersonType" name="actor_type" required>
                                    <option value="">Select type...</option>
                                    <option value="teacher">Teacher</option>
                                    <option value="staff">Staff</option>
                                </select>
                            </div>
                            <div class="col-md-8 form-group mb-2">
                                <label class="font-weight-bold">Select Person <span class="text-danger">*</span></label>
                                <select class="form-control actor-form-select" id="actorPersonSelect" name="actor_ref_id" required disabled>
                                    <option value="">Select type first...</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="store-actors-tab-scroll">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="actorTabList">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover" id="inventoryActorsTable">
                                        <thead class="bg-light">
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Type</th>
                                                <th>Categories</th>
                                                <th>Privileges</th>
                                                <th>Granted</th>
                                                <th width="140">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="inventoryActorsTableBody">
                                            @foreach($inventoryActors ?? [] as $i => $actor)
                                            <tr data-actor-id="{{ $actor['actorID'] }}">
                                                <td>{{ $i + 1 }}</td>
                                                <td><strong>{{ $actor['actor_name'] }}</strong></td>
                                                <td>{{ $actor['actor_type_label'] }}</td>
                                                <td class="small">{{ $actor['category_summary'] }}</td>
                                                <td class="small">{{ $actor['privileges_summary'] }}</td>
                                                <td class="small">{{ $actor['created_at'] }}<br><span class="text-muted">{{ $actor['granted_by'] }}</span></td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-outline-primary btn-edit-actor" data-id="{{ $actor['actorID'] }}"><i class="fa fa-pencil"></i></button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete-actor" data-id="{{ $actor['actorID'] }}" data-name="{{ $actor['actor_name'] }}"><i class="fa fa-trash"></i></button>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="actorTabAdd">
                                <div class="store-form-intro">
                                    Assign inventory access: choose person (above), then categories and privileges.
                                </div>

                                <div class="store-form-step">
                                    <div class="store-form-step-head">
                                        <span class="store-step-num">1</span>
                                        <div>
                                            <p class="store-step-title">Category access</p>
                                            <p class="store-step-hint">All categories, or only selected ones.</p>
                                        </div>
                                    </div>
                                    <div class="form-group mb-0">
                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="actorScopeAll" name="actorCategoryScope" class="custom-control-input" value="all" checked>
                                            <label class="custom-control-label" for="actorScopeAll">All categories</label>
                                        </div>
                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="actorScopeSpecific" name="actorCategoryScope" class="custom-control-input" value="specific">
                                            <label class="custom-control-label" for="actorScopeSpecific">Specific categories only</label>
                                        </div>
                                        <div id="actorCategoryChecks" class="store-form-check-panel mt-2" style="display:none;">
                                            <div class="store-checkbox-toolbar">
                                                <button type="button" class="btn btn-sm btn-outline-secondary store-check-all-btn" data-target="#actorCategoryChecks">Select All</button>
                                                <button type="button" class="btn btn-sm btn-outline-secondary store-check-none-btn" data-target="#actorCategoryChecks">Deselect All</button>
                                            </div>
                                            @foreach($allCategories ?? $categories as $cat)
                                            <div class="custom-control custom-checkbox">
                                                <input type="checkbox" class="custom-control-input actor-category-check" id="actorCat{{ $cat->categoryID }}" value="{{ $cat->categoryID }}">
                                                <label class="custom-control-label" for="actorCat{{ $cat->categoryID }}">{{ $cat->category_name }}</label>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="store-form-step">
                                    <div class="store-form-step-head">
                                        <span class="store-step-num">2</span>
                                        <div>
                                            <p class="store-step-title">Privileges</p>
                                            <p class="store-step-hint">What this person is allowed to do in Inventory.</p>
                                        </div>
                                    </div>
                                    <div class="form-group mb-0">
                                        <div id="actorPrivilegeChecks">
                                            <div class="store-checkbox-toolbar">
                                                <button type="button" class="btn btn-sm btn-outline-secondary store-check-all-btn" data-target="#actorPrivilegeChecks">Select All</button>
                                                <button type="button" class="btn btn-sm btn-outline-secondary store-check-none-btn" data-target="#actorPrivilegeChecks">Deselect All</button>
                                            </div>
                                            <div class="row">
                                            @foreach(\App\Models\StoreInventoryActor::privilegeLabels() as $key => $label)
                                            <div class="col-md-6">
                                                <div class="custom-control custom-checkbox mb-2">
                                                    <input type="checkbox" class="custom-control-input actor-privilege-check" id="actorPriv{{ $key }}" value="{{ $key }}">
                                                    <label class="custom-control-label" for="actorPriv{{ $key }}">{{ $label }}</label>
                                                </div>
                                            </div>
                                            @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer" id="actorModalFooter" style="display:none;">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
                <button type="submit" form="inventoryActorForm" class="btn btn-primary-custom" id="btnSaveInventoryActor">
                    <i class="fa fa-save"></i> Save Actor Access
                </button>
            </div>
        </div>
    </div>
</div>
