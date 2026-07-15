import os
import re

files_to_convert = [
    'about', 'blogdetails', 'career', 'contact', 'event', 
    'gallery', 'meeting', 'offerpage', 'policy', 'restaurant', 
    'room', 'services', 'spa', 'testimonial', 'theater', 'wedding'
]

for name in files_to_convert:
    src_file = f"{name}.php"
    if os.path.exists(src_file):
        os.makedirs(name, exist_ok=True)
        dest_file = os.path.join(name, 'index.php')
        os.rename(src_file, dest_file)
        
        with open(dest_file, 'r', encoding='utf-8') as f:
            content = f.read()
            
        content = re.sub(r'include\([\'"]screen/', 'include(\'../screen/', content)
        content = re.sub(r'include\s+[\'"]screen/', 'include \'../screen/', content)
        content = re.sub(r'include\([\'"]christmas/', 'include(\'../christmas/', content)
        content = re.sub(r'include\s+[\'"]christmas/', 'include \'../christmas/', content)
        
        with open(dest_file, 'w', encoding='utf-8') as f:
            f.write(content)
        print(f"Converted {name}")
