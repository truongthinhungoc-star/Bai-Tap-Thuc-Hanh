// let id = 0;

// function sell() {

//     // Lấy dữ liệu
//     let productName = document.getElementById("productName").value;
//     let quantity = document.getElementById("quantity").value;
//     let unitPrice = document.getElementById("unitPrice").value;
//     let discount = document.getElementById("discount").value;

//     // Tính tiền
//     let subtotal = quantity * unitPrice * (100 - discount) / 100;

//     // Tăng ID
//     id++;

//     // Thêm sản phẩm vào bảng
//     let productList = document.getElementById("productList");

//     productList.innerHTML += `
//         <tr>
//             <td>${id}</td>
//             <td>${productName}</td>
//             <td>${quantity}</td>
//             <td>${unitPrice}</td>
//             <td>${discount}</td>
//             <td>${subtotal}</td>
//         </tr>
//     `;
// }

// function cancel() {

//     document.getElementById("productName").value = "";
//     document.getElementById("quantity").value = "";
//     document.getElementById("unitPrice").value = "";
//     document.getElementById("discount").value = "";

// }

var id = 0;

function sell()
{
    id++;

    var pname = document.getElementById("productName").value;
    var qty = document.getElementById("quantity").value;
    var price = document.getElementById("unitPrice").value;
    var dc = document.getElementById("discount").value;

    var sub = qty * price * (1 - dc / 100);

    var row = "<tr>";

    row += "<td>" + id + "</td>";
    row += "<td>" + pname + "</td>";
    row += "<td>" + qty + "</td>";
    row += "<td>" + price + "</td>";
    row += "<td>" + dc + "</td>";
    row += "<td>" + sub + "</td>";

    row += "</tr>";

    document.getElementById("productList").innerHTML += row;
}

function cancel()
{
    document.getElementById("productName").value = "";
    document.getElementById("quantity").value = "";
    document.getElementById("unitPrice").value = "";
    document.getElementById("discount").value = "";
}