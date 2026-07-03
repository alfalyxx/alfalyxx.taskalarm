# alfalyxx.taskalarm — быстрый доступ к чатам задач в Bitrix24

Модуль добавляет в **правую панель мессенджера** (compact navigation) иконку под колокольчиком. Клик открывает раздел **«Чаты задач»**, счётчик зеркалирует нативный `tasksTask` Bitrix24.

**Разработчик:** [Alexander Fast (alfalyxx)](https://github.com/alfalyxx), lyxx@mail.ru

## Установка

1. Скопируйте папку в `/local/modules/alfalyxx.taskalarm/`.
2. Установите модуль в **Настройки → Настройки продукта → Модули**.
3. Убедитесь, что подключены модули `im`, `tasks`, `intranet`.

> Модуль без префикса партнёра (`taskalarm`) **не отображается** в списке модулей коробки. Используйте формат `alfalyxx.taskalarm`.

## Идентификаторы

| Параметр | Значение |
|----------|----------|
| MODULE_ID | `alfalyxx.taskalarm` |
| Класс установщика | `alfalyxx_taskalarm` |
| Namespace PHP | `Alfalyxx\Taskalarm` |
| Extension JS | `alfalyxx.taskalarm.header-badge` |
| Счётчик UI | `tasksTask` (нативный Bitrix24) |

## Поведение

- Иконка в `.bx-im-compact-navigation__container`, **сразу под колокольчиком**
- Иконка: `ui-icon-set --o-check-list`
- Счётчик: `BX.UI.Counter`, синхронизация через Pull и DOM `[data-mib-counter-id="tasksTask"]`
- При нуле непрочитанных — только иконка, без badge
- Клик: `BX.Intranet.Bitrix24.ChatMenu:onSelect` с `id: tasksTask`
- Скрипт подключается **на всех страницах портала**, кроме `/online/`

## Настройки

**Настройки → Настройки продукта → Модули → alfalyxx.taskalarm → Настройки**

| Опция | Описание |
|-------|----------|
| CSS-селектор якоря | Элемент внутри compact-navigation (по умолчанию — иконка колокольчика) |

## Сборка JS (опционально)

```bash
cd install/js/header-badge
npx bitrix build
```

После правок в `src/` обновляйте `dist/app.bundle.js`.

## Проверка

1. Откройте любую страницу портала (не `/online/`) — иконка справа под колокольчиком.
2. Счётчик совпадает с вкладкой «Чаты задач».
3. Клик переключает на «Чаты задач», не на общий список чатов.

### Диагностика в консоли

```javascript
document.querySelector('.bx-im-compact-navigation__container')
document.getElementById('alfalyxx-taskalarm-chat-badge')
typeof BX.Alfalyxx?.Taskalarm?.HeaderBadge
```
