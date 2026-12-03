# Иллюстрации карусели

Созданы 03.12.2026 встроенным инструментом `image_gen`; CLI/API не использовались. Одна генерация на услугу. Итоговые файлы — `wp-content/themes/strojka/assets/service-photo-*.webp`; соответствие услугам — `service-photos.json`.

Это сгенерированные иллюстрации услуг, не портфолио выполненных объектов. Исходные PNG оставлены в каталоге generated_images Codex; в проект и Git включены только очищенные WebP. Подготовка: `php .local-tools/prepare-service-photos.php` (пути исходников передаются локальным, исключённым из Git файлом `timeweb-generated-sources.json`). Проверка RIFF-чанков, миниатюр и карусели: `python .local-tools/check-service-photos.py`.

## Промпт дома

Use case: photorealistic-natural. Create one photorealistic wide landscape photograph for a Russian residential construction services website card. Subject: a finished modest modern detached two-storey country house, light plaster and wood facade, pitched dark metal roof, realistic central Russian green landscape and birch trees, paved front path, natural warm overcast daylight. Architectural editorial photography, authentic materials, no luxury mansion, no people, no text, no signs, no logos, no watermark. Wide 3:2 composition, house centered with safe edges for 3:2 and 16:9 cropping. This is a generated illustrative service image, not documentary evidence of a real company project.

## Общая рамка остальных семи промптов

Use case: photorealistic-natural. Generate ONE wide landscape photographic service illustration for a Russian residential construction website. [SUBJECT] Natural summer daylight, realistic textures and construction details, restrained colors, authentic editorial photography, wide 3:2 composition, main subject centered with safe edges for cropping, no text, no captions, no logo, no watermark. A generated illustrative scene, not documentary evidence of a real company project.

## SUBJECT

- foundation: A newly completed reinforced concrete slab foundation for a detached home, clean rectangular slab raised above gravel bed, neat edge formwork and a small visible area of tied reinforcement nearby, a rural central Russian building plot, safe tidy site. Slightly elevated three-quarter view.
- roof: Close architectural view of a freshly installed dark graphite standing seam metal pitched roof on a modest country house, straight ridge and flashing, visible gutter, birches in background, realistic roofing workmanship, no workers.
- cabin: A newly completed single-storey Russian log house and bathhouse made of rounded natural honey-colored logs, neat notched corners, pitched charcoal roof, simple timber porch, green country plot in central Russia, no chalet mountains.
- seal: Detailed close-up of wooden log wall joints with neatly applied light tan flexible sealant between rounded honey-colored logs, a gloved worker hand using a professional caulking gun correctly along one horizontal joint, authentic timber grain, shallow depth of field, no face.
- trees: A professional arborist on the ground wearing helmet, visor, hearing protection, gloves and forestry protective trousers, standing safely beside already cut tree trunk sections on a cleared country plot, chainsaw switched off on the ground well away, green deciduous woodland background, no dangerous cutting action.
- concrete: A freshly finished rectangular gray concrete parking pad for a car at a modest country house, smooth matte broom finished surface with straight saw cut expansion joints, gravel shoulders, wooden fence, one ordinary unbranded car parked at the far end, central Russian suburban landscape.
- landscape: A completed landscaped country house garden in central Russia: neat interlocking paving stone walkway and small terrace, clipped grass, low perennial planting beds, subtle drainage edging, modest modern detached home in background, no people.

## Обновление установленного сайта

После развёртывания темы из Git: `wp --path=PUBLIC_HTML eval-file PRIVATE_REPOSITORY/.local-tools/import-service-photos.php PRIVATE_BACKUP.json`.

Импорт проверяет все восемь файлов и услуг до изменений, сохраняет предыдущие ID изображений, создаёт медиатеку и миниатюры, назначает alt и поле ACF. Повторный запуск использует существующие изображения по SHA-256. Пользовательские страницы и другие поля услуг не меняются. Импорт нужен отдельно от Git, поскольку выбор изображений хранится в базе WordPress.
