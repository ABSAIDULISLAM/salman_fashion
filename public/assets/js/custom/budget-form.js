/** .......... dynamic button start .......... */
$(document).ready(function () {

    "use strict";

    $('.view-budget').on('click', function () {
        var url = $(this).data('url');
        $.ajax({
            type: "GET",
            url: url,
            dataType: "json",
            success: function (response) {
                $('.budget-view-modal').html(response.data);
            },
        });

        $('#budget-view').modal('show');
    });

    // yarn
    function disableRemoveFeature3() {
        var tr = $(".duplicate-three");
        var trash = $(".remove-three");
        if (tr.length === 1) {
            trash.css("display", "none");
        } else {
            trash.css("display", "block");
        }
    }

    $(".add-btn-three").click(function () {
        let length = parseInt($(".duplicate-three").length);
        $(".duplicate-three:last").clone().insertAfter("tr.duplicate-three:last");
        $('.duplicate-three:last .yarn-unit-price').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $('.duplicate-three:last .yarn-qty').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $('.duplicate-three:last .yarn-cost').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $('.duplicate-three:last .yarn-pre-cost').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $(".yarn-unit-price:last").val(0);
        $(".yarn-qty:last").val(0);
        $(".yarn-cost:last").val(0);
        $(".yarn-pre-cost:last").val(0);
        $('.duplicate-three:last .clear-input').val('');
        disableRemoveFeature3();
    });

    $(".remove-three").click(function () {
        $("tr.duplicate-three:last").remove();
        disableRemoveFeature3();
        // quantity
        var total_yarn_qty = 0;
        $('.yarn-qty').each(function () {
            total_yarn_qty += parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0);
        });
        $('.total-yarn-qty').text(total_yarn_qty)
        // cost
        var total_yarn_cost = 0;
        $('.yarn-cost').each(function () {
            total_yarn_cost += parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0);
        });
        $('.total-yarn-cost').text(total_yarn_cost)
        // pre-cost
        var total_yarn_pre_cost = 0;
        $('.yarn-pre-cost').each(function () {
            total_yarn_pre_cost += parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0);
        });
        $('.total-yarn-pre-cost').text(total_yarn_pre_cost);
        totalFab()
    });

    // knit
    function disableRemoveFeature4() {
        var tr = $(".duplicate-four");
        var trash = $(".remove-four");
        if (tr.length === 1) {
            trash.css("display", "none");
        } else {
            trash.css("display", "block");
        }
    }
    $(".add-btn-four").click(function () {
        let length = parseInt($(".duplicate-four").length);
        $(".duplicate-four:last").clone().insertAfter("tr.duplicate-four:last");
        $('.duplicate-four:last .knit-unit-price').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $('.duplicate-four:last .knit-qty').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $('.duplicate-four:last .knit-cost').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $('.duplicate-four:last .knit-pre-cost').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $(".knit-unit-price:last").val(0);
        $(".knit-qty:last").val(0);
        $(".knit-cost:last").val(0);
        $(".knit-pre-cost:last").val(0);
        $('.duplicate-four:last .clear-input').val('');
        disableRemoveFeature4()
    });
    $(".remove-four").click(function () {
        $("tr.duplicate-four:last").remove();
        disableRemoveFeature4();
        //quantity
        var total_knit_qty = 0;
        $('.knit-qty').each(function () {
            total_knit_qty += parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0)
        });
        $('.total-knit-qty').text(total_knit_qty);
        //cost
        var total_knit_cost = 0;
        $('.knit-cost').each(function () {
            total_knit_cost += parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0);
        });
        $('.total-knit-cost').text(total_knit_cost);
        //pre-cost
        var total_knit_pre_cost = 0;
        $('.knit-pre-cost').each(function () {
            total_knit_pre_cost += parseFloat($(this).val() && !isNaN($(this).val()) ? $(this).val() : 0)
        });
        $('.total-knit-pre-cost').text(total_knit_pre_cost);
        totalFab()
    });


    // dfa (Dyeing+Finishing, AOP)
    function disableRemoveFeature5() {
        var tr = $(".duplicate-five");
        var trash = $(".remove-five");
        if (tr.length === 1) {
            trash.css("display", "none");
        } else {
            trash.css("display", "block");
        }
    }
    $(".add-btn-five").click(function () {
        let length = parseInt($(".duplicate-five").length);
        $(".duplicate-five:last").clone().insertAfter("tr.duplicate-five:last");
        $('.duplicate-five:last .dfa-unit-price').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $('.duplicate-five:last .dfa-qty').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $('.duplicate-five:last .dfa-cost').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $('.duplicate-five:last .dfa-pre-cost').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $(".dfa-unit-price:last").val(0);
        $(".dfa-qty:last").val(0);
        $(".dfa-cost:last").val(0);
        $(".dfa-pre-cost:last").val(0);
        $('.duplicate-five:last .clear-input').val('');
        disableRemoveFeature5();
    });
    $(".remove-five").click(function () {
        $("tr.duplicate-five:last").remove();
        disableRemoveFeature5();
        //quantity
        var total_dfa_qty = 0;
        $('.dfa-qty').each(function () {
            total_dfa_qty += parseFloat($(this).val() && !isNaN($(this).val()) ? $(this).val() : 0)
        });
        $('.total-dfa-qty').text(total_dfa_qty);
        //cost
        var total_dfa_cost = 0;
        $('.dfa-cost').each(function () {
            total_dfa_cost += parseFloat($(this).val() && !isNaN($(this).val()) ? $(this).val() : 0);
        });
        $('.total-dfa-cost').text(total_dfa_cost)
        //pre-cost
        var total_dfa_pre_cost = 0;
        $('.dfa-pre-cost').each(function () {
            total_dfa_pre_cost += parseFloat($(this).val() && !isNaN($(this).val()) ? $(this).val() : 0)
        });
        $('.total-dfa-pre-cost').text(total_dfa_pre_cost);
        totalFab()
    });


    // accessories
    function disableRemoveFeature6() {
        var tr = $(".duplicate-six");
        var trash = $(".remove-six");
        if (tr.length === 1) {
            trash.css("display", "none");
        } else {
            trash.css("display", "block");
        }
    }
    $(".add-btn-six").click(function () {
        $(".duplicate-six:last").clone().insertAfter("tr.duplicate-six:last");
        let length = parseInt($(".duplicate-six").length);
        $('.duplicate-six:last .accessories-unit-price').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $('.duplicate-six:last .accessories-qty').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $('.duplicate-six:last .accessories-cost').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $('.duplicate-six:last .accessories-pre-cost').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $(".accessories-unit-price:last").val(0);
        $(".accessories-qty:last").val(0);
        $(".accessories-cost:last").val(0);
        $(".accessories-pre-cost:last").val(0);
        $('.duplicate-six:last .clear-input').val('');
        disableRemoveFeature6();
    });
    $(".remove-six").click(function () {
        $("tr.duplicate-six:last").remove();
        disableRemoveFeature6();
        //quantity
        var total_accessories_qty = 0;
        $('.accessories-qty').each(function () {
            total_accessories_qty += parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0);
        });
        $('.total-accessories-qty').text(total_accessories_qty);
        //cost
        var total_accessories_cost = 0;
        $('.accessories-cost').each(function () {
            total_accessories_cost += parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0);
        });
        $('.total-accessories-cost').text(total_accessories_cost);
        //pre-cost
        var total_accessories_pre_cost = 0;
        $('.accessories-pre-cost').each(function () {
            total_accessories_pre_cost += parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0);
        });
        $('.total-accessories-pre-cost').text(total_accessories_pre_cost);
        totalMakingCost();
    });

    // print
    function disableRemoveFeature7() {
        var tr = $(".duplicate-seven");
        var trash = $(".remove-seven");
        if (tr.length === 1) {
            trash.css("display", "none");
        } else {
            trash.css("display", "block");
        }
    }
    $(".add-btn-seven").click(function () {
        let length = parseInt($(".duplicate-seven").length);
        $(".duplicate-seven:last").clone().insertAfter("tr.duplicate-seven:last");
        $('.duplicate-seven:last .order-qty').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $('.duplicate-seven:last .process-loss').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $('.duplicate-seven:last .cutting-qty').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $('.duplicate-seven:last .unit').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $('.duplicate-seven:last .total-value').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $('.duplicate-seven:last .print-cost').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $('.duplicate-seven:last .print-pre-cost').attr('data-length', length).addClass(`${length}`).removeClass(`${length - 1}`);
        $(".order-qty:last").val(0);
        $(".process-loss:last").val(0);
        $(".cutting-qty:last").val(0);
        $(".unit:last").val(0);
        $(".total-value:last").val(0);
        $(".print-cost:last").val(0);
        $(".print-pre-cost:last").val(0);
        $('.duplicate-seven:last .clear-input').val('');
        disableRemoveFeature7()
    });
    $(".remove-seven").click(function () {
        $("tr.duplicate-seven:last").remove();
        disableRemoveFeature7();
        //quantity
        var total_print_qty = 0;
        $('.print-qty').each(function () {
            total_print_qty += parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0);
        });
        $('.total-print-qty').text(total_print_qty);
        //cost
        var total_print_cost = 0;
        $('.print-cost').each(function () {
            total_print_cost += parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0);
        });
        $('.total-print-cost').text(total_print_cost);
        //pre-cost
        var total_print_pre_cost = 0;
        $('.print-pre-cost').each(function () {
            total_print_pre_cost += parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0);
        });
        $('.total-print-pre-cost').text(total_print_pre_cost);
        totalMakingCost();
    });
});
/** ...........dynamic button end................. */


/** ............ create form start ................ */

// dropdown use to input start
$('#order').on('change', function () {
    var orderId = $(this).val();
    var url = $('#get-order').val();
    $.ajax({
        type: "GET",
        url: url + `?order_id=` + orderId,
        dataType: "json",
        success: function (response) {
            console.log(response);

            // Reset form and clear totals
            $('.ajaxform_instant_reload').trigger('reset');
            $('.clear').text('0');

            // Populate order details
            $('.order-class').val(orderId);
            $('#payment').val(response.order.payment_mode);
            $('#party_name').val(response.order.party.name);
            $('#party_id').val(response.order.party.id);
            $('#party_type').val(response.order.party.type);
            $('#order_image').attr('src', response.order.image);

            // Calculate totals from order details
            let totalTotalPrice = 0;
            let totalUnitPrice = 0;
            let totalQty = 0;
            let numberOfOptions = response.details.length;

            response.details.forEach(function (detail) {
                totalTotalPrice += parseFloat(detail.total_price);
                totalUnitPrice += parseFloat(detail.unit_price);
                totalQty += parseFloat(detail.qty);
            });

            $('#quantity').val(totalQty.toFixed(3));
            $('#lc').val(totalTotalPrice.toFixed(3));
            let averageUnitPrice = totalUnitPrice / numberOfOptions;
            $('#unit_price').val(averageUnitPrice.toFixed(3));
            $('#unit_price').closest('td').prev().text('Avg. Unit Price:');

            // Function to calculate and update footer totals
            function updateFooterTotals(section) {
                let totalQty = 0;
                let totalConsumption = 0;
                let totalDemand = 0;

                $(`#${section}-body tr:not(.${section}-footer)`).each(function() {
                    const qty = parseFloat($(this).find(`.${section}-qty`).val()) || 0;
                    const consumption = parseFloat($(this).find(`.${section}-consumption`).val()) || 0;
                    const demandInput = section === 'trim' ? $(this).find('.accessories-demand') : $(this).find(`.${section}-demand`);
                    const demand = parseFloat(demandInput.val()) || 0;
                    
                    totalQty += qty;
                    totalConsumption += (qty * consumption);
                    totalDemand += demand;
                });

                $(`.total-${section}-qty`).text(totalQty.toFixed(3));
                $(`#${section}_qty`).val(totalQty.toFixed(3));
                $(`.total-${section}-consumption`).text(totalConsumption.toFixed(3));
                $(`#${section}_consumption`).val(totalConsumption.toFixed(3));
                
                // Special handling for trim section's demand display
                if (section === 'trim') {
                    $(`.total-accessories-demand`).text(totalDemand.toFixed(3));
                    $(`#accessories_demand`).val(totalDemand.toFixed(3));
                } else {
                    $(`.total-${section}-demand`).text(totalDemand.toFixed(3));
                    $(`#${section}_demand`).val(totalDemand.toFixed(3));
                }
            }

            // Function to calculate row total
            function calculateRowTotal(row, section) {
                const qty = parseFloat(row.find(`.${section}-qty`).val()) || 0;
                const consumption = parseFloat(row.find(`.${section}-consumption`).val()) || 0;
                row.find(`.${section}-total`).val((qty * consumption).toFixed(2));
            }

            // Populate Fabric Table
            $('#fabric-body').empty();
            let initialFabricQty = 0;
            let initialFabricConsumption = 0;
            
            response.fabrics.forEach(function (fabric, index) {
                fabric.sizes.forEach(function (size) {
                    const qty = parseFloat(size.order_details.qty) || 0;
                    const consumption = parseFloat(size.consumption) || 0;
                    const totalConsumption = (qty * consumption).toFixed(2);
                    
                    initialFabricQty += qty;
                    initialFabricConsumption += parseFloat(totalConsumption);

                    let val = `
                        <tr class="fabric-row">
                            <td style="display: none;"><input type="text" value="${size.id}" name="fabric_size_id[]" class="form-control clear-input mt-2"></td>
                            <td style="display: none;"><input type="text" value="${size.fabric_id}" name="fabric_id[]" class="form-control clear-input mt-2"></td>
                            <td><input type="text" value="${fabric.fabric_for}" name="fab_for[]" class="form-control clear-input mt-2" placeholder="Fabric For"></td>
                            <td><input type="text" value="${fabric.fabric_name}" name="fabric_name[]" class="form-control clear-input mt-2" placeholder="Fabric Name"></td>
                            <td><input type="text" value="${size.size}" name="fabric_size[]" class="form-control clear-input mt-2" placeholder="Size"></td>
                            <td><input type="text" value="${size.consumption}" name="fabric_consumption[]" class="form-control clear-input mt-2 fabric-consumption" placeholder="Consumption"></td>
                            <td><input type="text" value="${qty}" name="fabric_qty[]" class="form-control clear-input fabric-qty" placeholder="Quantity"></td>
                            <td><input type="text" value="${totalConsumption}" name="fabric_st_consumption[]" class="form-control clear-input fabric-total count-total" placeholder="Total Fabric Consumption" readonly></td>
                            <td><input type="number" name="fabric_demand[]" class="form-control fabric-demand" placeholder="Total Fabric Cost"></td>
                        </tr>
                    `;
                    $('#fabric-body').append(val);
                });
            });

            // Add fabric footer
            let fabricFooter = `
                <tr class="fabric-footer">
                    <td colspan="4"><b>Total Fabric Cost</b></td>
                    <td><b class="total-fabric-qty clear">${initialFabricQty.toFixed(3)}</b></td>
                    <input type="hidden" value="${initialFabricQty.toFixed(3)}" name="fabric_qty_total" id="fabric_qty">
                    <td><b class="total-fabric-consumption clear">${initialFabricConsumption.toFixed(3)}</b></td>
                    <input type="hidden" value="${initialFabricConsumption.toFixed(3)}" name="fabric_total_consumption" id="fabric_consumption">
                    <td><b class="total-fabric-demand clear">0</b></td>
                    <input type="hidden" value="0" name="fabric_total_demand" id="fabric_demand">
                    <input type="hidden" value="0" name="pre_cost_desc[fabric]" id="pre_cost_desc_fabric">
                </tr>
            `;
            $('#fabric-body').append(fabricFooter);

            // Populate Job Table
            $('#job-body').empty();
            let initialJobQty = 0;
            let initialJobConsumption = 0;
            
            response.jobs.forEach(function (job, index) {
                job.sizes.forEach(function (size) {
                    const qty = parseFloat(size.order_details.qty) || 0;
                    const consumption = parseFloat(size.consumption) || 0;
                    const totalConsumption = (qty * consumption).toFixed(2);
                    
                    initialJobQty += qty;
                    initialJobConsumption += parseFloat(totalConsumption);

                    let val = `
                        <tr class="job-row">
                            <td style="display: none;"><input type="text" value="${size.id}" name="job_size_id[]" class="form-control clear-input mt-2"></td>
                            <td style="display: none;"><input type="text" value="${size.job_id}" name="job_id[]" class="form-control clear-input mt-2"></td>
                            <td><input type="text" value="${job.job_for}" name="job_for[]" class="form-control clear-input mt-2" placeholder="Job For"></td>
                            <td><input type="text" value="${job.job_name}" name="job_name[]" class="form-control clear-input mt-2" placeholder="Job Name"></td>
                            <td><input type="text" value="${size.size}" name="size[]" class="form-control clear-input mt-2" placeholder="Size" disabled></td>
                            <td><input type="text" value="${size.consumption}" name="job_consumption[]" class="form-control clear-input mt-2 job-consumption" placeholder="Consumption"></td>
                            <td><input type="text" value="${qty}" name="job_qty[]" class="form-control clear-input job-qty" placeholder="Quantity"></td>
                            <td><input type="text" value="${totalConsumption}" name="job_st_consumption[]" class="form-control clear-input job-total count-total" placeholder="Total Job Consumption" readonly></td>
                            <td><input type="number" name="job_demand[]" class="form-control job-demand" placeholder="Total Job Cost"></td>
                        </tr>
                    `;
                    $('#job-body').append(val);
                });
            });

            // Add job footer
            let jobFooter = `
                <tr class="job-footer">
                    <td colspan="4"><b>Total Job Cost</b></td>
                    <td><b class="total-job-qty clear">${initialJobQty.toFixed(3)}</b></td>
                    <input type="hidden" value="${initialJobQty.toFixed(3)}" name="job_total_qty" id="job_qty">
                    <td><b class="total-job-consumption clear">${initialJobConsumption.toFixed(3)}</b></td>
                    <input type="hidden" value="${initialJobConsumption.toFixed(3)}" name="job_total_consumption" id="job_consumption">
                    <td><b class="total-job-demand clear">0</b></td>
                    <input type="hidden" value="0" name="job_total_demand" id="job_demand">
                    <input type="hidden" value="0" name="pre_cost_desc[job]" id="pre_cost_desc_job">
                </tr>
            `;
            $('#job-body').append(jobFooter);

            // Populate Trim Table
            $('#trim-body').empty();
            let initialTrimQty = 0;
            let initialTrimConsumption = 0;
            
            response.trims.forEach(function (trim, index) {
                trim.sizes.forEach(function (size) {
                    const qty = parseFloat(size.order_details.qty) || 0;
                    const consumption = parseFloat(size.consumption) || 0;
                    const totalConsumption = (qty * consumption).toFixed(2);
                    
                    initialTrimQty += qty;
                    initialTrimConsumption += parseFloat(totalConsumption);

                    let val = `
                        <tr class="trim-row">
                            <td style="display: none;"><input type="text" value="${size.id}" name="trim_size_id[]" class="form-control clear-input mt-2"></td>
                            <td style="display: none;"><input type="text" value="${size.trim_id}" name="trim_id[]" class="form-control clear-input mt-2"></td>
                            <td><input type="text" value="${trim.trim_name}" name="trim_name[]" class="form-control clear-input mt-2" placeholder="Trim Name"></td>
                            <td><input type="text" value="${trim.trim_details || 'N/A'}" name="trim_details[]" class="form-control clear-input mt-2" placeholder="Trim Details"></td>
                            <td><input type="text" value="${size.size}" name="size[]" class="form-control clear-input mt-2" placeholder="Size" disabled></td>
                            <td><input type="text" value="${size.consumption}" name="trim_consumption[]" class="form-control clear-input mt-2 trim-consumption" placeholder="Consumption"></td>
                            <td><input type="text" value="${qty}" name="trim_qty[]" class="form-control clear-input trim-qty" placeholder="Quantity"></td>
                            <td><input type="text" value="${totalConsumption}" name="trim_st_consumption[]" class="form-control clear-input trim-total count-total" placeholder="Total Trim Consumption" readonly></td>
                            <td><input type="number" name="accessories_demand[]" class="form-control accessories-demand" placeholder="Total Trim Cost"></td>
                        </tr>
                    `;
                    $('#trim-body').append(val);
                });
            });

            // Add trim footer
            let trimFooter = `
                <tr class="trim-footer">
                    <td colspan="4"><b>Total Trim Cost</b></td>
                    <td><b class="total-accessories-qty clear">${initialTrimQty.toFixed(3)}</b></td>
                    <input type="hidden" value="${initialTrimQty.toFixed(3)}" name="trim_total_qty" id="accessories_qty">
                    <td><b class="total-accessories-consumption clear">${initialTrimConsumption.toFixed(3)}</b></td>
                    <input type="hidden" value="${initialTrimConsumption.toFixed(3)}" name="trim_total_consumption" id="accessories_consumption">
                    <td><b class="total-accessories-demand clear">0</b></td>
                    <input type="hidden" value="0" name="trim_total_demand" id="accessories_demand">
                    <input type="hidden" value="0" name="pre_cost_desc[accessories]" id="pre_cost_desc_accessories">
                </tr>
            `;
            $('#trim-body').append(trimFooter);

            // Event handlers for dynamic calculations
            $(document).on('input', '.fabric-qty, .fabric-consumption', function() {
                const row = $(this).closest('.fabric-row');
                calculateRowTotal(row, 'fabric');
                updateFooterTotals('fabric');
            });

            $(document).on('input', '.fabric-demand', function() {
                updateFooterTotals('fabric');
            });

            $(document).on('input', '.job-qty, .job-consumption', function() {
                const row = $(this).closest('.job-row');
                calculateRowTotal(row, 'job');
                updateFooterTotals('job');
            });

            $(document).on('input', '.job-demand', function() {
                updateFooterTotals('job');
            });

            $(document).on('input', '.trim-qty, .trim-consumption', function() {
                const row = $(this).closest('.trim-row');
                calculateRowTotal(row, 'trim');
                updateFooterTotals('trim');
            });

            $(document).on('input', '.accessories-demand', function() {
                updateFooterTotals('trim');
            });

            // Trigger initial calculations
            $('.fabric-row').each(function() {
                calculateRowTotal($(this), 'fabric');
            });
            $('.job-row').each(function() {
                calculateRowTotal($(this), 'job');
            });
            $('.trim-row').each(function() {
                calculateRowTotal($(this), 'trim');
            });
            updateFooterTotals('fabric');
            updateFooterTotals('job');
            updateFooterTotals('trim');
        },
        error: function (xhr, status, error) {
            console.error('Error fetching order data:', error);
        }
    });
});


// $(document).on('keyup','.fabric-demand',function(){

// $('#fabric_demand')=$(this).val;


// });



$('.costing-style').on('change', function () {

    // console.log('change');
    let selectedOption = $(".costing-style option:selected");
    let selectedValue = selectedOption.val();

    if (selectedValue === "all") {
        $('.all-hide').addClass('d-none');
        $('.all-hide').val('');
        let totalTotalPrice = 0;
        let totalUnitPrice = 0;
        var numberOfOptions = 0;
        let totalQty = 0;
        $('.style-dropdown-container option[data-total_price]').each(function () {
            totalTotalPrice += parseFloat($(this).data('total_price'));
        });
        $('.style-dropdown-container option[data-unit_price]').each(function () {
            totalUnitPrice += parseFloat($(this).data('unit_price'));
            numberOfOptions++;
        });
        $('.style-dropdown-container option[data-unit_price]').each(function () {
            totalQty += parseFloat($(this).data('qty'));
        });

        $('#quantity').val(totalQty.toFixed(3));
        $('#lc').val(totalTotalPrice.toFixed(3));

        var averageUnitPrice = totalUnitPrice / numberOfOptions;
        $('#unit_price').val(averageUnitPrice.toFixed(3));
        $('#unit_price').closest('td').prev().text('Avg. Unit Price:');

    } else {
        $('.all-hide').removeClass('d-none');
        $('#color').val(selectedOption.data("color"));
        $('#shipment_date').val(selectedOption.data("shipment_date"));
        $('#quantity').val(selectedOption.data("qty"));
        $('#unit_price').val(selectedOption.data("unit_price"));
        $('#unit_price').closest('td').prev().text('Unit Price:');
        $('#lc').val(selectedOption.data("total_price"));
    }
    $('.count-total').trigger('input');
    $('.yarn-qty').trigger('input');
    $('.knit-qty').trigger('input');
    $('.dfa-qty').trigger('input');
    $('.accessories-qty').trigger('input');
    $('.finance-value').trigger('input');
    $('.deferred-value').trigger('input');
    $('.machine').trigger('input');
});

// ###### Fabric calculation & accessories START. ######
// count length
$(document).on('input', '.count-total', function() {
    var length = $(this).data('length');  // unique id
    countTotal(length);
})

function countTotal(length) {
    let lc = $('#lc').val(); // Lc value

    //yarn calculation
    let yarn_unit_price = parseFloat($('.yarn-unit-price.'+length).val());
    let yarn_qty        = parseFloat($('.yarn-qty.'+length).val());
    let yarn_cost       = yarn_unit_price * yarn_qty;
    $('.yarn-cost.'+length).val(yarn_cost.toFixed(3));
    countTotalYarnCost();
    // pre cost
    let yarn_Pre_cal = (yarn_cost * 100)/lc;
    $('.yarn-pre-cost.'+length).val(yarn_Pre_cal.toFixed(3));
    countTotalYarnPreCost();

    //knitting calculation
    let knit_unit_price = parseFloat($('.knit-unit-price.'+length).val());
    let knit_qty        = parseFloat($('.knit-qty.'+length).val());
    let knit_cost       = knit_unit_price * knit_qty;
    $('.knit-cost.'+length).val(knit_cost.toFixed(3));
    countTotalKnitCost();
    // pre cost
    let knit_pre_cal = (knit_cost * 100)/lc;
    $('.knit-pre-cost.'+length).val(knit_pre_cal.toFixed(3));
    countTotalKnitPreCost();

    //dfa calculation
    let dfa_unit_price = parseFloat($('.dfa-unit-price.'+length).val());
    let dfa_qty        = parseFloat($('.dfa-qty.'+length).val());
    let dfa_cost       = dfa_unit_price * dfa_qty;
    $('.dfa-cost.'+length).val(dfa_cost.toFixed(3));
    countTotalDfaCost();
    // pre cost
    let dfa_pre_cal = (dfa_cost * 100)/lc;
    $('.dfa-pre-cost.'+length).val(dfa_pre_cal.toFixed(3));
    countTotalDfaPreCost();

    // accessories calculation
    let accessories_unit_price = parseFloat($('.accessories-unit-price.'+length).val());
    let accessories_qty        = parseFloat($('.accessories-qty.'+length).val());
    let accessories_cost       = accessories_unit_price * accessories_qty;
    $('.accessories-cost.'+length).val(accessories_cost.toFixed(3));
    countTotalAccessoriesCost();
    // pre cost
    let accessories_pre_cal = (accessories_cost * 100)/lc;
    $('.accessories-pre-cost.'+length).val(accessories_pre_cal.toFixed(3));
    countTotalAccessoriesPreCost();

    // print calculation
    let process_loss = parseFloat($('.order-qty.'+length).val());
    let order_qty    = parseFloat($('.process-loss.'+length).val());
    let cutting_qty  = process_loss * order_qty;
    let unit_dzn    = parseFloat($('.unit.'+length).val());
    let total_value = (unit_dzn * cutting_qty)/12
    $('.cutting-qty.'+length).val(cutting_qty.toFixed(3));
    $('.total-value.'+length).val(total_value.toFixed(3));
    $('.print-cost.'+length).val(total_value.toFixed(3));
    countTotalPrintCost();
    // pre cost
    let print_Pre_cal = (total_value * 100)/lc;
    $('.print-pre-cost.'+length).val(print_Pre_cal.toFixed(3));
    countTotalPrintPreCost();
}
function countTotalYarnCost() {
    var total_yarn_cost = 0;
    $('.yarn-cost').each(function () {
        total_yarn_cost += parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0);
    });
    $('.total-yarn-cost').text(total_yarn_cost);
    $('#yarn_cost').val(total_yarn_cost); // hidden value
    totalFab();
}
function countTotalYarnPreCost() {
    var total_yarn_pre_cost = 0;
    $('.yarn-pre-cost').each(function () {
        total_yarn_pre_cost += parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0);
    });
    $('.total-yarn-pre-cost').text(total_yarn_pre_cost);
    $('#pre_cost_desc_yarn').val(total_yarn_pre_cost); // hidden value
    totalFab();
}

function countTotalKnitCost(){
    var total_knit_cost = 0;
    $('.knit-cost').each(function () {
        total_knit_cost += parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0);
    });
    $('.total-knit-cost').text(total_knit_cost);
    $('#knitting_cost').val(total_knit_cost); // hidden value
    totalFab();
}
function countTotalKnitPreCost(){
    let total_knit_pre_cost = 0;
    $('.knit-pre-cost').each(function () {
        total_knit_pre_cost += parseFloat($(this).val() && !isNaN($(this).val()) ? $(this).val() : 0)
    });
    $('.total-knit-pre-cost').text(total_knit_pre_cost);
    $('#pre_cost_desc_knitting').val(total_knit_pre_cost); // hidden value
    totalFab();
}

function countTotalDfaCost(){
    var total_dfa_cost = 0;
    $('.dfa-cost').each(function () {
        total_dfa_cost += parseFloat($(this).val() && !isNaN($(this).val()) ? $(this).val() : 0);
    });
    $('.total-dfa-cost').text(total_dfa_cost)
    $('#dfa_cost').val(total_dfa_cost); // hidden value
    totalFab();
}
function countTotalDfaPreCost(){
    var total_dfa_pre_cost = 0;
    $('.dfa-pre-cost').each(function () {
        total_dfa_pre_cost += parseFloat($(this).val() && !isNaN($(this).val()) ? $(this).val() : 0)
    });
    $('.total-dfa-pre-cost').text(total_dfa_pre_cost);
    $('#pre_cost_desc_dfa').val(total_dfa_pre_cost); // hidden value
    totalFab();
}

function countTotalAccessoriesCost(){
    let total_accessories_cost = 0;
    $('.accessories-cost').each(function () {
        total_accessories_cost += parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0);
    });
    $('.total-accessories-cost').text(total_accessories_cost);
    $('#accessories_cost').val(total_accessories_cost); // hidden value
    totalMakingCost();
}

function countTotalAccessoriesPreCost(){
    let total_accessories_pre_cost = 0;
    $('.accessories-pre-cost').each(function () {
        total_accessories_pre_cost += parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0);
    });
    $('.total-accessories-pre-cost').text(total_accessories_pre_cost);
    $('#pre_cost_desc_accessories').val(total_accessories_pre_cost); // hidden value
    totalMakingCost();
}

function countTotalPrintCost(){
    var total_print_cost = 0;
    $('.print-cost').each(function () {
        total_print_cost += parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0);
    });
    $('.total-print-cost').text(total_print_cost);
    $('#print_cost').val(total_print_cost); // hidden value
    totalMakingCost();
    grandTotal();

}
function countTotalPrintPreCost(){
    var total_print_pre_cost = 0;
    $('.print-pre-cost').each(function () {
        total_print_pre_cost += parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0);
    });
    $('.total-print-pre-cost').text(total_print_pre_cost);
    $('#pre_cost_desc_print').val(total_print_pre_cost); // hidden value
    totalMakingCost();
}


// ###### Fabric calculation & accessories END. ######

// yarn calculation
$(document).on('input', '.yarn-qty', function () {
    let total_yarn_qty = 0;
    $('.yarn-qty').each(function () {
        total_yarn_qty += parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0);
    });
    $('.total-yarn-qty').text(total_yarn_qty);
    $('#yarn_qty').val(total_yarn_qty); // hidden value
    totalFab();
})

// knitting calculation
$(document).on('input', '.knit-qty', function () {
    var total_knit_qty = 0;
    $('.knit-qty').each(function () {
        total_knit_qty += parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0)
    });
    $('.total-knit-qty').text(total_knit_qty);
    $('#knitting_qty').val(total_knit_qty); // hidden value
    totalFab();
})

// dfa (Dyeing+Finishing, AOP) calculation
$(document).on('input', '.dfa-qty', function () {
    var total_dfa_qty = 0;
    $('.dfa-qty').each(function () {
        total_dfa_qty += parseFloat($(this).val() && !isNaN($(this).val()) ? $(this).val() : 0)
    });
    $('.total-dfa-qty').text(total_dfa_qty);
    $('#dfa_qty').val(total_dfa_qty); // hidden value
    totalFab();
})

// total fabric calculation
function totalFab() {
    //total quantity
    let total_yarn_qty = parseFloat($('.total-yarn-qty').text()) + parseFloat($('.total-knit-qty').text()) + parseFloat($('.total-dfa-qty').text());
    $('.total-fabric-qty').text(total_yarn_qty);
    $('#fabric_qty').val(total_yarn_qty); // hidden value
    //total cost
    let total_yarn_cost = parseFloat($('.total-yarn-cost').text()) + parseFloat($('.total-knit-cost').text()) + parseFloat($('.total-dfa-cost').text());
    $('.total-fabric-cost').text(total_yarn_cost);
    $('#fabric_cost').val(total_yarn_cost); // hidden value
    //total pre-cost
    let total_yarn_pre_cost = parseFloat($('.total-yarn-pre-cost').text()) + parseFloat($('.total-knit-pre-cost').text()) + parseFloat($('.total-dfa-pre-cost').text());
    $('.total-fabric-pre-cost').text(total_yarn_pre_cost.toFixed(3));
    $('#pre_cost_desc_fabric').val(total_yarn_pre_cost); // hidden value
    totalMakingCost();
}

//accessories
$(document).on('input', '.accessories-qty', function () {
    var total_accessories_qty = 0;
    $('.accessories-qty').each(function () {
        total_accessories_qty += parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0);
    });
    $('.total-accessories-qty').text(total_accessories_qty);
    $('#accessories_qty').val(total_accessories_qty); // hidden value
    totalMakingCost();
})

$(document).on('input', '.finance-value', function () {
    let finance_value = parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0);
    let lc = $('#lc').val(); // Lc value
    let cal = (finance_value/100) * lc;
    $(".finance-cost").val(cal.toFixed(3));
    // pre cost
    $('.finance-pre-cost').val(finance_value.toFixed(3));
    grandTotal();
})

$(document).on('input', '.deferred-value', function () {
    let deferred_value = parseFloat($(this).val() && $(this).val() != NaN ? $(this).val() : 0);
    let lc = $('#lc').val(); // Lc value
    let cal = (deferred_value/100) * lc;
    $(".deferred-cost").val(cal.toFixed(3));
    // pre cost
    $('.deferred-pre-cost').val(deferred_value.toFixed(3));
    grandTotal();
})

// Total fabric & accessories cost
function totalMakingCost(){
    //total-cost
    let total_cost = parseFloat($('.total-fabric-cost').text()) + parseFloat($('.total-accessories-cost').text());
    $('.total-making-cost').text(total_cost.toFixed(3));
    $('#total_making_cost').val(total_cost); // hidden value

    //pre-cost
    let pre_cost = parseFloat($('.total-fabric-pre-cost').text()) + parseFloat($('.total-accessories-pre-cost').text());
    $('.total-making-pre-cost').text(pre_cost.toFixed(3));
    $('#total_making_pre_cost').val(pre_cost); // hidden value
    grandTotal();
    factory();
}

$('#other_cost').on('input', grandTotal);

// Grand total calculation
function grandTotal() {
    //grand-cost
    let grand_cost = 0;
     grand_cost = parseFloat($('.total-fabric-cost').text()) + parseFloat($('.total-accessories-cost').text()) +
    parseFloat($('.finance-cost').val()) + parseFloat($('.deferred-cost').val()) + parseFloat($('#other_cost').val() && !isNaN($('#other_cost').val()) ? $('#other_cost').val() : 0);

    $('.grand-total-cost').text(grand_cost.toFixed(3));

    $('#grand_cost').val(grand_cost); // hidden value

    //grand-pre-cost
    let grand_pre_cost = parseFloat($('.total-fabric-pre-cost').text()) + parseFloat($('.total-accessories-pre-cost').text()) +
        parseFloat($('.finance-pre-cost').val()) + parseFloat($('.deferred-pre-cost').val());

    $('.grand-total-pre-cost').text(grand_pre_cost.toFixed(3));
    $('#pre_cost_desc_grand').val(grand_pre_cost); // hidden value

    factory();

}


function factory(){
    let lc =parseFloat( $('#lc').val()) // Lc value

    //FACTORY CM TOTAL
    let factory_total =   parseFloat($('#total_making_cost').val()) ;
    $('#factory_cm_cost').text(factory_total.toFixed(3));
    $('#factoryCmCost').val(factory_total); // hidden field

    let factory_total_pre = parseFloat($('#total_making_pre_cost').val());
    $('#factory_cm_pre_cost').text(factory_total_pre);
    $('#factoryCmPreCost').val(factory_total_pre); // hidden field

    // TOTAL EXPENSE
    let total_expense =  parseFloat($('.grand-total-cost').text());
    $('#total_expense_cost').text(total_expense.toFixed(3));
    $('#totalExpenseCost').val(total_expense); // hidden field

    let total_expense_pre_cost = parseFloat($('.grand-total-pre-cost').text());
    $('#total_expense_pre_cost').text(total_expense_pre_cost.toFixed(3));
    $('#totalExpensePreCost').val(total_expense_pre_cost); // hidden field

    // NET EARNING
    let net_earning_cost = lc - total_expense;
    net_earning_cost = net_earning_cost.toFixed(3)
    net_earning_cost = isFinite(net_earning_cost) ? net_earning_cost : 0;
    $('#net_earning_cost').text(net_earning_cost);
    $('#netEarningCost').val(net_earning_cost); // hidden field

    let net_earning_pre_cost = (net_earning_cost * 100)/lc;
    net_earning_pre_cost = net_earning_pre_cost.toFixed(3)
    net_earning_pre_cost = isFinite(net_earning_pre_cost) ? net_earning_pre_cost : 0;
    $('#net_earning_pre_cost').text(net_earning_pre_cost);
    $('#netEarningPreCost').val(net_earning_pre_cost); // hidden field
}
/** ........create form end........ */
