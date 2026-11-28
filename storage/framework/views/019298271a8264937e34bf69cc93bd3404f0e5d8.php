<?php $__env->startSection('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/plugin/datatables/responsive.dataTables.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('assets/plugin/datatables/dataTables.bootstrap5.min.css')); ?>">
<?php $__env->stopSection(); ?>
<?php $__env->startSection('body'); ?>
    <div class="body d-flex py-lg-3 py-md-2">
        <div class="container-xxl">
            <div class="row align-items-center">
                <div class="border-0 mb-4">
                    <div
                        class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                        <h3 class="h4 mb-0"><?php echo e(__('pages.containers_list')); ?></h3>
                        <?php if(auth()->user()->role == 'admin'): ?>
                            <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                                <button type="button" class="btn btn-primary border lift mt-1" onclick="createContainer()">
                                    <i class="icofont-plus-circle me-2 fs-6"></i><?php echo e(__('pages.add_new_container')); ?></button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div> <!-- Row end  -->
        </div>
    </div>

    <script>
        var input = document.getElementById("container_code");
        input.addEventListener("keypress", function(event) {
            if (event.key === "Enter") {
                event.preventDefault();
                window.location.replace("load-container/" + input.value);
            }
        });
    </script>

    <div class="body d-flex py-lg-3 py-md-2">
        <div class="container-xxl">
            <div class="row clearfix g-3">
                <div class="col-sm-12">
                    <div class="card border-dark mb-3">
                        <div class="card-header pt-3 d-flex  bg-transparent">
                            <h6 class="mb-0 fw-bold"><?php echo e(__('pages.containers_list')); ?></h6>
                        </div>
                        <div class="card-body">
                            <table id="containersTable" class="table table-hover align-middle mb-0" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th><?php echo e(__('pages.container_number')); ?></th>
                                        <th><?php echo e(__('pages.code')); ?></th>
                                        <th><?php echo e(__('pages.agent_name')); ?></th>
                                        <th><?php echo e(__('pages.port_name')); ?></th>
                                        <th><?php echo e(__('pages.capacity')); ?></th>
                                        <th><?php echo e(__('pages.shipping_date')); ?></th>
                                        <th><?php echo e(__('pages.status')); ?></th>
                                        <th><?php echo e(__('pages.turnover')); ?></th>
                                        <th><?php echo e(__('pages.payment_status')); ?></th>
                                        <th><?php echo e(__('pages.actions')); ?></th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div><!-- Row End -->
        </div>
    </div>


    <!-- Add Container -->
    <div class="modal fade" id="addContainer" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-top modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title  fw-bold" id="containerLabel"> <?php echo e(__('pages.add_new_container')); ?> </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post">
                    <?php echo method_field('POST'); ?>
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <div id="error-div"></div>
                        <div class="deadline-form">
                            <div class="row g-3 mb-3">
                                <input type="hidden" name="update_id" id="update_id">
                                <input type="hidden" name="currency_id" id="currency_id" value="2">
                                <div class="col">
                                    <label for="container_number" class="form-label"> <?php echo e(__('pages.container_number')); ?> <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="container_number" name="container_number"
                                         required>
                                </div>
                                <div class="col">
                                    <label for="container_number" class="form-label"> <?php echo e(__('pages.container_code')); ?> </label>
                                    <input type="text" min="1" class="form-control" id="container_type" name="container_type"
                                        >
                                </div>
                            </div>
                        </div>

                        <div class="deadline-form">
                            <div class="row g-3 mb-3">
                                <div class="col">
                                    <label for="port" class="form-label"> <?php echo e(__('pages.port_name')); ?> <span class="text-danger">*</span></label>
                                    <select name="port" onclick="removeDuplicateOptions(this.id)" id="port"
                                        class="form-select" required>
                                    </select>
                                </div>
                                <div class="col">
                                    <label for="agent" class="form-label"> <?php echo e(__('pages.route_agent')); ?> <span
                                            class="text-danger">*</span></label>
                                    <select name="agent" onclick="removeDuplicateOptions(this.id)" id="agent"
                                        class="form-select" required>
                                    </select>
                                </div>
                                <div class="col">
                                    <label for="warehouse_id" class="form-label"> <?php echo e(__('pages.warehouse_name')); ?> <span
                                            class="text-danger">*</span></label>
                                    <select name="warehouse_id" id="warehouse_id" class="form-select"
                                        onclick="removeDuplicateOptions(this.id)" required>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="deadline-form">
                            <div class="row g-3 mb-3">
                                <div class="col">
                                    <label for="ship_line" class="form-label"> <?php echo e(__('pages.ship_line')); ?> </label>
                                    <div class="input-group has-validation">
                                        <input type="text" class="form-control" id="ship_line"
                                            aria-describedby="inputGroupPrepend" required name="ship_line"
                                            >
                                        <div class="invalid-feedback">
                                            <?php echo e(__('pages.error')); ?>

                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <label for="exampleFormControlInput777" class="form-label"> <?php echo e(__('pages.free_time')); ?> </label>
                                    <div class="input-group has-validation">
                                        <input type="number" class="form-control" id="free_time" required
                                            aria-describedby="inputGroupPrepend" name="free_time"
                                            >
                                        <div class="invalid-feedback">
                                            <?php echo e(__('pages.error')); ?>

                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <label for="exampleFormControlInput977" class="form-label"> <?php echo e(__('pages.container_b_l')); ?> </label>
                                    <input type="text" class="form-control" id="b_l" name="b_l"
                                        >
                                </div>
                            </div>
                        </div>


                        <div class="deadline-form">
                            <div class="row g-3 mb-3">
                                <div class="col">
                                    <label for="shipping_date" class="form-label"> <?php echo e(__('pages.shipment_date')); ?> <span
                                            class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="shipping_date" name="shipping_date"
                                        value="<?php echo e(date('Y-m-d')); ?>" required>
                                </div>
                                <div class="col">
                                    <label for="shipping_date" class="form-label"> <?php echo e(__('pages.loading_date')); ?> </label>
                                    <input type="date" class="form-control" id="loading_date" name="loading_date"
                                        value="<?php echo e(date('Y-m-d')); ?>" required>
                                </div>
                                <div class="col">
                                    <label for="description" class="form-label"> <?php echo e(__('pages.description')); ?> </label>
                                    <textarea name="description" id="description" class="form-control" cols="30" rows="1"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="deadline-form">
                            <div class="row g-3 mb-3">
                                <div class="col">
                                    <label for="size" class="form-label"> <?php echo e(__('pages.container_capacity')); ?> <span class="text-danger">*</span></label>
                                    <select name="size" required id="size" class="form-select">
                                    </select>
                                </div>
                                <div class="col">
                                    <label for="consignee_id" class="form-label"> <?php echo e(__('pages.consignee')); ?> <span
                                            class="text-danger">*</span></label>
                                    <select name="consignee_id" onclick="removeDuplicateOptions(this.id)"
                                        id="consignee_id" class="form-select">
                                    </select>
                                </div>
                                <div class="col">
                                    <label for="notify_party_id" class="form-label"> <?php echo e(__('pages.notify_party')); ?> <span
                                            class="text-danger">*</span></label>
                                    <select name="notify_party_id" onclick="removeDuplicateOptions(this.id)"
                                        id="notify_party_id" class="form-select">
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"> <?php echo e(__('pages.close')); ?> </button>
                        <button type="submit" class="btn btn-primary" id="save-container-btn"> <?php echo e(__('pages.create')); ?> </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
    <script src="<?php echo e(asset('assets/bundles/dataTables.bundle.js')); ?>"></script>

    <script type="text/javascript">
        function removeDuplicateOptions(id) {
            var dropdown = document.getElementById(id);
            var existingValues = {};
            var options = dropdown.getElementsByTagName("option");

            for (var i = options.length - 1; i >= 0; i--) {
                var value = options[i].value;

                if (existingValues[value]) {
                    dropdown.removeChild(options[i]);
                } else {
                    existingValues[value] = true;
                }
            }
        }

        $(function() {
            var table = $('#containersTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "<?php echo e(route('containers.index')); ?>",
                columns: [{
                        data: 'number',
                        name: 'number'
                    },
                    {
                        data: 'container_number',
                        name: 'container_number'
                    },
                    {
                        data: 'container_type',
                        name: 'container_type'
                    },
                    {
                        data: 'agent',
                        name: 'agent'
                    },
                    {
                        data: 'port',
                        name: 'port'
                    },
                    {
                        data: 'size',
                        name: 'size'
                    },
                    {
                        data: 'shipping_date',
                        name: 'shipping_date'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'balance',
                        name: 'balance'
                    },
                    {
                        data: 'payment_status',
                        name: 'payment_status'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ]

            });
        });

        function reloadTable() {
            $('#containersTable').DataTable().ajax.reload();
        }

        $("#save-container-btn").click(function(event) {
            event.preventDefault();
            if ($("#update_id").val() == null || $("#update_id").val() == "") {
                storeContainer();
            } else {
                updateContainer();
            }
        })


        function createContainer() {
            $("#alert-div").html("");
            $("#error-div").html("");
            $("#update_id").val("");
            $("#addContainer").find('#save-container-btn').prop("disabled", false);
            $("#container_number").val("").prop("disabled", false);
            $("#container_type").val("").prop("disabled", false);

            let port = "<option value='' selected disabled><?php echo e(__('pages.select_port')); ?></option>" +
                "<?php $__currentLoopData = $ports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>" +
                "<option value='<?php echo e($item->id); ?>'><?php echo e($item->port_name); ?></option>" +
                "<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>";
            let agent = "<option value='' selected disabled><?php echo e(__('pages.select_agent')); ?></option>" +
                "<?php $__currentLoopData = $agents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>" +
                "<option value='<?php echo e($item->id); ?>'><?php echo e($item->name); ?></option>" +
                "<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>";
            let warehouse = "<option value='' selected disabled><?php echo e(__('pages.select_warehouse')); ?></option>" +
                "<?php $__currentLoopData = $warehouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>" +
                "<option value='<?php echo e($item->id); ?>'><?php echo e($item->name); ?></option>" +
                "<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>";

            let consignee = "<option value='' selected disabled><?php echo e(__('pages.select_consignee')); ?></option>" +
                "<?php $__currentLoopData = $consignees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>" +
                "<option value='<?php echo e($item->id); ?>'><?php echo e($item->name); ?></option>" +
                "<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>";

            let notify_party = "<option value='' selected disabled><?php echo e(__('pages.select_notify_party')); ?></option>" +
                "<?php $__currentLoopData = $notify_parties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>" +
                "<option value='<?php echo e($item->id); ?>'><?php echo e($item->name); ?></option>" +
                "<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>";

            let size = "<option value='' selected disabled><?php echo e(__('pages.select_capacity')); ?></option>" +
                        "<option value='CBM Container'><?php echo e(__('pages.cbm_container')); ?></option>" +
                        "<option value='Full Container'><?php echo e(__('pages.full_container')); ?></option>";

            $("#container_type").val("").prop("disabled", false);
            $("#size").empty().append(size).prop("disabled", false);
            $("#port").append(port).prop("disabled", false);
            $("#agent").append(agent).prop("disabled", false);
            $("#warehouse_id").append(warehouse).prop("disabled", false);
            $("#consignee_id").append(consignee).prop("disabled", false);
            $("#notify_party_id").append(notify_party).prop("disabled", false);
            $("#ship_line").val("").prop("disabled", false);
            $("#free_time").val("").prop("disabled", false);
            $("#b_l").val("").prop("disabled", false);
            $("#shipping_date").val("").prop("disabled", false);
            $("#loading_date").val("").prop("disabled", false);
            $("#description").val("").prop("disabled", false);

            $("#addContainer").modal('show');
        }

        function storeContainer() {
            $("#save-container-btn").prop('disabled', true);
            let data = {
                container_type: $("#container_type").val(),
                container_number: $("#container_number").val(),
                port: $("#port").val(),
                size: $("#size").val(),
                agent: $("#agent").val(),
                warehouse_id: $("#warehouse_id").val(),
                consignee_id: $("#consignee_id").val(),
                notify_party_id: $("#notify_party_id").val(),
                currency_id: $("#currency_id").val(),
                free_time: $("#free_time").val(),
                ship_line: $("#ship_line").val(),
                b_l: $("#b_l").val(),
                shipping_date: $("#shipping_date").val(),
                loading_date: $("#loading_date").val(),
                description: $("#description").val(),
            };
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: '<?php echo e(route('containers.store')); ?>',
                type: "POST",
                data: data,
                success: function(response) {
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: '<?php echo e(__('pages.container_added')); ?>',
                        showConfirmButton: false,
                        timer: 2000
                    });
                    $("#container_type").val("");
                    $("#container_number").val("");
                    $("#port").html("");
                    $("#size").html("");
                    $("#agent").html("");
                    $("#warehouse_id").html("");
                    $("#consignee_id").html("");
                    $("#notify_party_id").html("");
                    $("#ship_line").val("");
                    $("#free_time").val("");
                    $("#b_l").val("");
                    $("#shipping_date").val("");
                    $("#loading_date").val("");
                    $("#description").val("");
                    reloadTable();
                    $("#addContainer").modal('hide');
                    $("#save-container-btn").prop('disabled', false);
                },
                error: function(response) {
                    $("#save-container-btn").prop('disabled', false);
                    if (typeof response.responseJSON.errors !== 'undefined') {
                        let errors = response.responseJSON.errors;

                        let container_numberValidation = "";
                        if (typeof errors.container_number !== 'undefined') {
                            container_numberValidation = '<li>' + errors.container_number[0] + '</li>';
                        }

                        let agentValidation = "";
                        if (typeof errors.agent !== 'undefined') {
                            agentValidation = '<li>' + errors.agent[0] + '</li>';
                        }

                        let warehouse_idValidation = "";
                        if (typeof errors.warehouse_id !== 'undefined') {
                            warehouse_idValidation = '<li>' + errors.warehouse_id[0] + '</li>';
                        }

                        let currency_idValidation = "";
                        if (typeof errors.currency_id !== 'undefined') {
                            currency_idValidation = '<li>' + errors.currency_id[0] + '</li>';
                        }

                        let sizeValidation = "";
                        if (typeof errors.size !== 'undefined') {
                            sizeValidation = '<li>' + errors.size[0] + '</li>';
                        }

                        let shipping_dateValidation = "";
                        if (typeof errors.shipping_date !== 'undefined') {
                            shipping_dateValidation = '<li>' + errors.shipping_date[0] + '</li>';
                        }

                        let errorHtml = '<div class="alert alert-danger" role="alert">' +
                            '<b>Validation Error!</b>' +
                            '<ul>' + container_numberValidation + container_typeValidation + agentValidation +
                            warehouse_idValidation + currency_idValidation + sizeValidation +
                            shipping_dateValidation + '</ul>' +
                            '</div>';
                        $("#error-div").html(errorHtml);
                    }
                }
            });
        }


        function viewContainer(id) {
            $.ajax({
                url: 'viewcontainer/' + id,
                type: "GET",
                success: function(response) {
                    console.log(response);
                    let container_number = response.container_number;
                    let container_type = response.container_type;
                    let port_id = response.port;
                    let size = response.size;
                    let port_name = response.port_name;
                    let agent_id = response.agent;
                    let agent_name = response.agent_name;
                    let warehouse_id = response.warehouse_id;
                    let currency_id = response.currency_id;
                    let notify_party_id = response.notify_party_id;
                    let consignee_id = response.consignee_id;
                    let currency_name = response.currency_name;
                    let warehouse_name = response.warehouse_name;
                    let consignee_name = response.consignee_name;
                    let party_name = response.party_name;
                    let free_time = response.free_time;
                    let ship_line = response.ship_line;
                    let b_l = response.b_l;
                    let shipping_date = response.shipping_date;
                    let loading_date = response.loading_date;
                    let description = response.description;

                    let port = "<option value='" + port_id + "' selected>" + port_name + "</option>";
                    let size_option = "<option value='" + size + "' selected>" + size + "</option>";
                    let agent = "<option value='" + agent_id + "' selected>" + agent_name + "</option>";
                    let warehouse = "<option value='" + warehouse_id + "' selected>" + warehouse_name +
                        "</option>";
                    let consingee = "<option value='" + consignee_id + "' selected>" + consignee_name +
                        "</option>";
                    let party = "<option value='" + notify_party_id + "' selected>" + party_name + "</option>";

                    $("#addContainer").find('#containerLabel').html(container_number);

                    $("#addContainer").find('#container_number').val(container_number).prop("disabled", true);
                    $("#addContainer").find('#update_id').val(id).prop("disabled", true);
                    $("#addContainer").find('#port').append(port).prop("disabled", true);
                    $("#addContainer").find('#size').append(size_option).prop("disabled", true);
                    $("#addContainer").find('#agent').append(agent).prop("disabled", true);
                    $("#addContainer").find('#warehouse_id').append(warehouse).prop("disabled", true);
                    $("#addContainer").find('#consingee_id').append(consingee).prop("disabled", true);
                    $("#addContainer").find('#notify_party_id').append(party).prop("disabled", true);
                    $("#addContainer").find('#free_time').val(free_time).prop("disabled", true);
                    $("#addContainer").find('#ship_line').val(ship_line).prop("disabled", true);
                    $("#addContainer").find('#container_type').val(container_type).prop("disabled", true);
                    $("#addContainer").find('#b_l').val(b_l).prop("disabled", true);
                    $("#addContainer").find('#shipping_date').val(shipping_date).prop("disabled", true);
                    $("#addContainer").find('#description').val(description).prop("disabled", true);
                    $("#addContainer").find('#save-container-btn').prop("disabled", true);

                    $("#addContainer").on("shown.bs.modal", function() {}).modal('show');
                },
                error: function(response) {
                    console.log(response.responseJSON)
                }
            });
        }

        function editContainer(id) {
            $.ajax({
                url: 'viewcontainer/' + id,
                type: "GET",
                success: function(response) {
                    console.log(response);
                    let container_id = id;
                    let container_number = response.container_number;
                    let container_type = response.container_type;
                    let port_id = response.port;
                    let port_name = response.port_name;
                    let size = response.size;
                    let agent_id = response.agent;
                    let agent_name = response.agent_name;
                    let warehouse_id = response.warehouse_id;
                    let warehouse_name = response.warehouse_name;
                    let currency_id = response.currency_id;
                    let currency_name = response.currency_name;
                    let notify_party_id = response.notify_party_id;
                    let consignee_id = response.consignee_id;
                    let consignee_name = response.consignee_name;
                    let party_name = response.party_name;
                    let free_time = response.free_time;
                    let ship_line = response.ship_line;
                    let b_l = response.b_l;
                    let shipping_date = response.shipping_date;
                    let loading_date = response.loading_date;
                    let description = response.description;

                    let port = "<option value='" + port_id + "' selected>" + port_name + "</option>" +
                        "<?php $__currentLoopData = $ports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>" +
                        "<option value='<?php echo e($item->id); ?>'><?php echo e($item->port_name); ?></option>" +
                        "<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>";

                    let agent = "<option value='" + agent_id + "' selected>" + agent_name + "</option>" +
                        "<?php $__currentLoopData = $agents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>" +
                        "<option value='<?php echo e($item->id); ?>'><?php echo e($item->name); ?></option>" +
                        "<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>";


                    let warehouse = "<option value='" + warehouse_id + "' selected>" + warehouse_name +
                        "</option>" +
                        "<?php $__currentLoopData = $warehouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>" +
                        "<option value='<?php echo e($item->id); ?>'><?php echo e($item->name); ?></option>" +
                        "<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>";

                    let consignee = "<option value='" + consignee_id + "' selected>" + consignee_name +
                        "</option>" +
                        "<?php $__currentLoopData = $consignees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>" +
                        "<option value='<?php echo e($item->id); ?>'><?php echo e($item->name); ?></option>" +
                        "<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>";

                    let notify_party = "<option value='" + notify_party_id + "' selected>" + party_name +
                        "</option>" +
                        "<?php $__currentLoopData = $notify_parties; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>" +
                        "<option value='<?php echo e($item->id); ?>'><?php echo e($item->name); ?></option>" +
                        "<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>";

                    let size_op = "<option value='" + size + "' selected>" + size +
                        "</option>" +
                        "<option value='CBM Container'><?php echo e(__('pages.cbm_container')); ?></option>" +
                        "<option value='Full Container'><?php echo e(__('pages.full_container')); ?></option>";

                    $("#addContainer").find('#container_type').val(container_type).prop("disabled", false);
                    $("#addContainer").find('#containerLabel').html(container_number);

                    $("#addContainer").find('#container_number').val(container_number).prop("disabled", false);
                    $("#addContainer").find('#port').append(port).prop("disabled", false);
                    $("#addContainer").find('#size').append(size_op).prop("disabled", false);
                    $("#addContainer").find('#agent').append(agent).prop("disabled", false);
                    $("#addContainer").find('#warehouse_id').append(warehouse).prop("disabled", false);
                    $("#addContainer").find('#consignee_id').append(consignee).prop("disabled", false);
                    $("#addContainer").find('#notify_party_id').append(notify_party).prop("disabled", false);
                    $("#addContainer").find('#free_time').val(free_time).prop("disabled", false);
                    $("#addContainer").find('#ship_line').val(ship_line).prop("disabled", false);
                    $("#addContainer").find('#b_l').val(b_l).prop("disabled", false);
                    $("#addContainer").find('#shipping_date').val(shipping_date).prop("disabled", false);
                    $("#addContainer").find('#loading_date').val(loading_date).prop("disabled", false);
                    $("#addContainer").find('#description').val(description).prop("disabled", false);
                    $("#addContainer").find('#update_id').val(id);
                    $("#addContainer").find('#save-container-btn').html('Update').prop("disabled", false);

                    $("#addContainer").on("shown.bs.modal", function() {}).modal('show');
                },
                error: function(response) {
                    console.log(response.responseJSON)
                }
            });
        }

        function updateContainer() {
            let id = $("#update_id").val();

            $("#save-container-btn").prop('disabled', true);
            let data = {
                update_id: $("#update_id").val(),
                container_number: $("#container_number").val(),
                container_type: $("#container_type").val(),
                port: $("#port").val(),
                size: $("#size").val(),
                agent: $("#agent").val(),
                warehouse_id: $("#warehouse_id").val(),
                currency_id: $("#currency_id").val(),
                consignee_id: $("#consignee_id").val(),
                notify_party_id: $("#notify_party_id").val(),
                ship_line: $("#ship_line").val(),
                free_time: $("#free_time").val(),
                b_l: $("#b_l").val(),
                shipping_date: $("#shipping_date").val(),
                loading_date: $("#loading_date").val(),
                description: $("#description").val(),
            };
            console.log(data);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "update-container",
                type: "post",
                data: data,
                success: function(response) {
                    Swal.fire({
                        position: 'center',
                        icon: 'success',
                        title: '<?php echo e(__('pages.container_updated')); ?>',
                        showConfirmButton: false,
                        timer: 2000
                    });
                    $("#container_number").val("");
                    $("#container_type").val("");
                    $("#update_id").val("");
                    $("#port").html("");
                    $("#size").html("");
                    $("#agent").html("");
                    $("#warehouse_id").html("");
                    $("#consignee_id").html("");
                    $("#notify_party_id").html("");
                    $("#free_time").val("");
                    $("#ship_line").val("");
                    $("#b_l").val("");
                    $("#shipping_date").val("");
                    $("#loading_date").val("");
                    $("#description").val("");
                    reloadTable();
                    $("#addContainer").modal('hide');
                    $("#save-container-btn").prop('disabled', false);
                },
                error: function(response) {
                    $("#save-container-btn").prop('disabled', false);
                    if (typeof response.responseJSON.errors !== 'undefined') {
                        let errors = response.responseJSON.errors;


                        let container_numberValidation = "";
                        if (typeof errors.container_number !== 'undefined') {
                            container_numberValidation = '<li>' + errors.container_number[0] + '</li>';
                        }

                        let agentValidation = "";
                        if (typeof errors.agent !== 'undefined') {
                            agentValidation = '<li>' + errors.agent[0] + '</li>';
                        }
                        let warehouse_idValidation = "";
                        if (typeof errors.warehouse_id !== 'undefined') {
                            warehouse_idValidation = '<li>' + errors.currency_id[0] + '</li>';
                        }
                        let currency_idValidation = "";
                        if (typeof errors.warehouse_id !== 'undefined') {
                            currency_idValidation = '<li>' + errors.currency_id[0] + '</li>';
                        }
                        let shipment_sourceValidation = "";
                        if (typeof errors.shipment_source !== 'undefined') {
                            shipment_sourceValidation = '<li>' + errors.shipment_source[0] + '</li>';
                        }

                        let sizeValidation = "";
                        if (typeof errors.size !== 'undefined') {
                            sizeValidation = '<li>' + errors.size[0] + '</li>';
                        }

                        let shipping_dateValidation = "";
                        if (typeof errors.shipping_date !== 'undefined') {
                            shipping_dateValidation = '<li>' + errors.shipping_date[0] + '</li>';
                        }

                        let errorHtml = '<div class="alert alert-danger" role="alert">' +
                            '<b>Validation Error!</b>' +
                            '<ul>' + container_numberValidation + agentValidation + warehouse_idValidation +
                            currency_idValidation + sizeValidation +
                            shipment_sourceValidation + shipping_dateValidation + '</ul>' +
                            '</div>';
                        $("#error-div").html(errorHtml);
                    }
                }
            });

        }

        function deleteContainer(id) {
            Swal.fire({
                title: '<?php echo e(__('pages.are_you_sure')); ?>',
                text: '<?php echo e(__('pages.you_want_to_delete_this_container')); ?>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '<?php echo e(__('pages.yes')); ?>',
                cancelButtonText: '<?php echo e(__('pages.no')); ?>'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: 'deleteContainer/' + id,
                        type: "get",
                        success: function(response) {
                            Swal.fire({
                                position: 'center',
                                icon: 'success',
                                title: '<?php echo e(__('pages.container_deleted')); ?>',
                                showConfirmButton: false,
                                timer: 2000
                            });
                            reloadTable();
                        },
                        error: function(response) {
                            console.log(response.responseJSON);
                        }
                    });
                }
            });
        }
    </script>

    <script>
        var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

        function downloadPackingList(id) {
            $.ajax({
                url: 'downloadPackingList/' + id,
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    if (res === 'null') {
                        Swal.fire({
                            position: 'center',
                            icon: 'error',
                            title: '<?php echo e(__('pages.no_data_found')); ?>',
                            showConfirmButton: false,
                            timer: 2000
                        });
                    } else {
                        const data = res;
                        const link = document.createElement('a');
                        link.href = '/packings/' + data; // Update the file path here
                        link.setAttribute('download', data);
                        link.click();
                    }
                }
            });
        }
    </script>

    <script>
        $(document).ready(function() {
    $('#containers-table').on('click', '.dropdown-toggle-status', function() {
        $(this).parent().toggleClass('show');
    });

    $(document).on('click', function(event) {
        if (!$(event.target).closest('.btn-group').length) {
            $('.btn-group').removeClass('show');
        }
    });
});
        $(document).ready(function() {
    $('.dropdown-menu li a').click(function(e) {
        e.preventDefault(); // Prevent the default link behavior
        var status = $(this).text();
        var containerId = $(this).closest('.btn-group').data('container-id');

        $.ajax({
            url: '/containers/' + containerId + '/update-status',
            method: 'POST',
            data: {
                status: status,
                _token: '<?php echo e(csrf_token()); ?>'
            },
            success: function(response) {
                // Update the status display in the UI
                $('.btn-group[data-container-id="' + containerId + '"] button.dropdown-toggle')
                    .text(status)
                    .dropdown('toggle');

                console.log(response.message);
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    });
});
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mastaan/Code/LARAVEL PROJECTS/ERGPOWER/resources/views/containers.blade.php ENDPATH**/ ?>