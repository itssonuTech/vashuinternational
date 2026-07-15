import os
import re

files_to_update = ['screen/link.php', 'screen/script.php', 'screen/footer.php', 'screen/nav.php', 'index.php']

for filepath in files_to_update:
    if os.path.exists(filepath):
        with open(filepath, 'r', encoding='utf-8', errors='ignore') as f:
            content = f.read()
        
        # Replace href="/css..." with href="<?= SITE ?>css..."
        # Replace src="/img..." with src="<?= SITE ?>img..."
        # Replace src="/js..." with src="<?= SITE ?>js..."
        # Replace href="/img..." with href="<?= SITE ?>img..."
        
        new_content = re.sub(r'href="/([a-zA-Z0-9_-]+/)', r'href="<?= SITE ?>\1', content)
        new_content = re.sub(r'src="/([a-zA-Z0-9_-]+/)', r'src="<?= SITE ?>\1', new_content)
        
        if new_content != content:
            with open(filepath, 'w', encoding='utf-8') as f:
                f.write(new_content)
            print(f"Updated {filepath}")
