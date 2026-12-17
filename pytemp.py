import pyperclip

def convert_to_html_code(text):
    replacements = {
        'ñ': '&#241;',
        'á': '&#225;',
        'é': '&#233;',
        'í': '&#237;',
        'ó': '&#243;',
        'ú': '&#250;',
        'Ñ': '&#209;',
        'Á': '&#193;',
        'É': '&#201;',
        'Í': '&#205;',
        'Ó': '&#211;',
        'Ú': '&#218;',
        '~': '&nbsp;',
        '!': '&excl;',
        'Ü': '&Uuml;'
    }
    for char, html_code         in replacements.items():
        text = text.replace(char, html_code)
    return text

# Prueba el código con una cadena de texto
text = """Horchata artesanal con base de leche, Nuez, Fresas, Arándano, Rompope y Canela."""
converted_text = convert_to_html_code(text)

# Copia el texto convertido al portapapeles
pyperclip.copy(converted_text)

print("El texto convertido ha sido copiado al portapapeles.")
