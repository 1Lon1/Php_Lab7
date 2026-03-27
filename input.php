<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ввод массива для сортировки</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script>
        let elementCounter = 1;
        
        function addElement() {
            const table = document.getElementById('elements-table');
            const newRow = table.insertRow();
            
            const cellLabel = newRow.insertCell(0);
            const cellInput = newRow.insertCell(1);
            
            cellLabel.className = 'element-label';
            cellLabel.innerHTML = (elementCounter + 1) + '.';
            
            cellInput.innerHTML = '<input type="text" name="element' + elementCounter + '" class="element-input" required>';
            
            elementCounter++;
            document.getElementById('elementCount').value = elementCounter;
        }
    </script>
</head>
<body>
    <div class="container">
        <h1>Ввод массива для сортировки</h1>
        
        <form action="index.php" method="post" target="_blank">
            <div class="form-group">
                <label>Элементы массива:</label>
                <table id="elements-table" class="elements-table">
                    <tr>
                        <td class="element-label">1.
                        <td><input type="text" name="element0" class="element-input" required>
                    </tr>
                </table>
                <input type="hidden" id="elementCount" name="elementCount" value="1">
                <button type="button" class="btn btn-secondary" style="width: auto; padding: 8px 20px;" onclick="addElement()">+ Добавить еще один элемент</button>
            </div>
            
            <div class="form-group">
                <label>Алгоритм сортировки:</label>
                <select name="algorithm">
                    <option value="selection">Сортировка выбором</option>
                    <option value="bubble">Пузырьковая сортировка</option>
                    <option value="shell">Сортировка Шелла</option>
                    <option value="gnome">Сортировка садового гнома</option>
                    <option value="quick">Быстрая сортировка</option>
                    <option value="php_sort">Встроенная функция PHP (sort)</option>
                </select>
            </div>
            
            <div class="buttons">
                <button type="submit" class="btn btn-primary">Сортировать массив</button>
            </div>
            
            <div class="info-text">
                <strong>Инструкция:</strong> Введите элементы массива. Нажмите "Добавить еще один элемент" для добавления новых полей.
                При отправке формы откроется новая вкладка с процессом сортировки.
            </div>
        </form>
    </div>
</body>
</html>