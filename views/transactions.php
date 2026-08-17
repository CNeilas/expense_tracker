<!DOCTYPE html>
<html>
    <head>
        <title>Transactions</title>
        <style>
            table {
                width: 100%;
                border-collapse: collapse;
                text-align: center;
            }

            table tr th, table tr td {
                padding: 5px;
                border: 1px #eee solid;
            }

            tfoot tr th, tfoot tr td {
                font-size: 20px;
            }

            tfoot tr th {
                text-align: right;
            }
        </style>
    </head>
    <body>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Check #</th>
                    <th>Description</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach($csv_arr as $line) {
                        if($line[0] != "Date") {
                            echo "<tr>";
                                echo "<td>$line[0]</td>";
                                echo "<td>$line[1]</td>";
                             echo "<td>$line[2]</td>";
                            echo str_contains("$line[3]", "-") ? "<td style='color: red'>$line[3]</td>" : "<td style='color: green'>$line[3]</td>";
                            echo "</tr>";
                        }
                    }
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3">Total Income:</th>
                    <td><?= "$" . $total_income; ?></td>
                </tr>
                <tr>
                    <th colspan="3">Total Expense:</th>
                    <td><?= "$" . $total_expense ?></td>
                </tr>
                <tr>
                    <th colspan="3">Net Total:</th>
                    <td><?= "$" . $total_net; ?></td>
                </tr>
            </tfoot>
        </table>
    </body>
</html>

