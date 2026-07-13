<?php include('header.php');


$qot_price = 200000;
$adv_price = 100000;
$buy_price = 20000;
$total = $adv_price - $buy_price;
$profit = $qot_price - $total;

?>

<div class="container my-3">

    <div class="text-end mb-3">
        <button class="btn btn-success" onclick="add()">
            Add
        </button>
    </div>

    <!-- Quotation Information -->
    <div class="card shadow-sm mb-4">

        <div class="card-header bg-primary text-white text-center fw-bold">
            কোটেশন তথ্য
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-bordered mb-0 align-middle">

                    <thead class="table-light">

                        <tr class="text-center">
                            <th colspan="2">তারিখ</th>
                            <th>কোম্পানী</th>
                            <th>বিবরণ</th>
                            <th>কোটেশন মূল্য</th>
                            <th>অগ্রিম টাকা</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr class="text-center">

                            <td colspan="2">
                                10-06-2026
                            </td>

                            <td>
                                N Mohammad Plastice Industries
                            </td>

                            <td>
                                Plen Bend Mould
                            </td>

                            <td>

                                <input type="number" id="qtprice" class="form-control border-0 text-center" readonly
                                    value="200000" oninput="calculation(this)">

                            </td>

                            <td>

                                <input type="number" id="adv_price" class="form-control border-0 text-center" readonly
                                    value="100000">

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>



    <!-- Expense Information -->

    <div class="card shadow-sm">

        <div class="card-header bg-success text-white text-center fw-bold">
            খরচের হিসাব </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-bordered align-middle mb-0" id="table">

                    <thead class="table-light">

                        <tr class="text-center">

                            <th style="width:70px;">ক্রমিক</th>

                            <th style="min-width:160px;">
                                তারিখ
                            </th>

                            <th style="min-width:300px;">
                                বিবরণ
                            </th>

                            <th style="min-width:180px;">
                                টাকা
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php $i = 1; ?>

                        <tr>

                            <td class="text-center">
                                <?php echo $i++; ?>
                            </td>

                            <td>

                                <input type="date" class="form-control border-0 rounded-0">

                            </td>

                            <td>

                                <input type="text" class="form-control border-0 rounded-0" placeholder="বিবরণ লিখুন">

                            </td>

                            <td>

                                <input type="number" id="price" class="form-control border-0 rounded-0 text-end"
                                    placeholder="টাকার পরিমাণ" oninput="calculation(this)">

                            </td>

                        </tr>

                    </tbody>

                    <tfoot>

                        <tr>

                            <th colspan="3" class="text-end">
                                সর্বমোট
                            </th>

                            <th>

                                <input type="text" id="total" class="form-control border-0 text-end" readonly>

                            </th>

                        </tr>

                        <tr>

                            <th colspan="3" class="text-end">
                                কোটেশন মূল্য খরচ বাদ দিয়ে
                            </th>

                            <th>

                                <input type="text" id="qtbalance" class="form-control border-0 text-end" readonly>

                            </th>

                        </tr>

                        <tr>

                            <th colspan="3" class="text-end">
                                কোটেশন মূল্য থেকে অগ্রিম টাকা বাদ দিয়ে
                            </th>

                            <th>

                                <input type="text" id="advance" class="form-control border-0 text-end" readonly>

                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>

    </div>

</div>



<?php include('footer.php') ?>