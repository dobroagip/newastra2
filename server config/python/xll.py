import openpyxl
from collections import defaultdict

def parse_download_presto_xlsx(filepath):
    """
    Парсит прайс-лист из файла Excel.

    Args:
        filepath: Путь к файлу Excel (.xlsx).

    Returns:
        Словарь, где ключи - наименования товаров, а значения - словари с
        их характеристиками (цена, артикул и т.д.). Возвращает None, если
        возникла ошибка.
    """
    try:
        workbook = openpyxl.load_workbook(filepath, data_only=True) # data_only=True для получения значений, а не формул
        sheet = workbook.active # Используем активный лист

        # Извлекаем заголовки столбцов
        headers = [cell.value for cell in sheet[1]] # Предполагаем, что заголовки в первой строке

        # Создаем словарь для хранения данных
        products = defaultdict(dict)

        # Проходим по строкам, начиная со второй (первая - заголовки)
        for row in sheet.iter_rows(min_row=2):
            row_data = [cell.value for cell in row]
            if not all(x is None for x in row_data): # Пропускаем пустые строки
                product_name = row_data[2] # Предполагаем, что имя товара в первом столбце
                for i, value in enumerate(row_data[1:]): # Начиная со второго столбца
                    products[product_name][headers[i+1]] = value

        return dict(products) # Преобразуем defaultdict в обычный словарь

    except FileNotFoundError:
        print(f"Ошибка: Файл {filepath} не найден.")
        return None
    except Exception as e:
        print(f"Произошла ошибка при парсинге файла: {e}")
        return None


if __name__ == "__main__":
    filepath = "dowload_price_list.xlsx" # Замените на путь к вашему файлу
    parsed_data = parse_excel_price_list(filepath)

    if parsed_data:
        for product_name, attributes in parsed_data.items():
            print(f"Товар: {product_name}")
            for attribute, value in attributes.items():
                print(f" {attribute}: {value}")
            print("-" * 20)



