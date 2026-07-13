function add() {
        let table = document.querySelector("#table tbody");

        let row = document.createElement("tr");


        row.innerHTML = `
    <td><?php echo $i++; ?></td>
                    <td><input type="date" class="form-control rounded-0 border-0" placeholder="তারিখ"></td>
                    <td><input type="text" class="form-control rounded-0 border-0"
                            placeholder="বিবরণ লিখুন"> </td>
                    <td><input type="number" class="form-control rounded-0 border-0 text-end"
                            placeholder="টাকার পরিমাণ" id="price" oninput="calculation()"> </td>
                </tr>
    `;

        table.appendChild(row);
}


let price = document.getElementById("price");
let qtprice = document.getElementById("qtprice");
let adv_price = document.getElementById("adv_price");



function calculation() {
        let amount = parseFloat(qtprice.value) || 0;
        let advprice = parseFloat(adv_price.value) || 0;
        let d_price = 0;

        document.querySelectorAll("#price").forEach(function (input) {
                d_price += parseFloat(input.value) || 0;
        });

        document.getElementById("total").value = d_price.toFixed(2);

        let Balance = amount - d_price;

        document.getElementById("qtbalance").value = Balance.toFixed(2);

        let advbalance = Balance - advprice;

        document.getElementById("advance").value = advbalance.toFixed(2);
}


document.querySelectorAll("input[type='text']").forEach(input => {
        input.value = toBanglaNumber(input.value);
});