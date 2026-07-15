import os
import re

for root, dirs, files in os.walk('.'):
    for file in files:
        if file.endswith('.php'):
            filepath = os.path.join(root, file)
            with open(filepath, 'r', encoding='utf-8') as f:
                content = f.read()
            
            # Replace src="/ and href="/ with src="<?= SITE ?> and href="<?= SITE ?>
            new_content = re.sub(r'href="/(?!/)', 'href="<?= SITE ?>', content)
            new_content = re.sub(r'src="/(?!/)', 'src="<?= SITE ?>', new_content)
            
            if new_content != content:
                with open(filepath, 'w', encoding='utf-8') as f:
                    f.write(new_content)
                print(f"Updated {filepath}")
