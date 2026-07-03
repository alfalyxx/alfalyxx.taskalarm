(function (exports) {
	'use strict';

	const CHAT_MENU_ID = 'tasksTask';
	const CHAT_MENU_ITEM_ID = 'chat-menu_taskstask';
	const MOUNT_MAX_ATTEMPTS = 60;
	const MOUNT_INTERVAL_MS = 500;

	let mountObserver = null;
	let counterInstance = null;
	let counterHostElement = null;
	let counterObserver = null;
	let options = {};
	let pullBound = false;
	let CounterClass = null;

	function logWarning(message, error) {
		if (typeof console !== 'undefined' && console.warn) {
			console.warn('[alfalyxx.taskalarm] ' + message, error || '');
		}
	}

	function findCompactNavAnchor(customSelector) {
		const container = document.querySelector('.bx-im-compact-navigation__container');
		if (!container) {
			return null;
		}

		if (customSelector) {
			const customNode = container.querySelector(customSelector);
			if (customNode) {
				return customNode;
			}
		}

		const notificationIcon = container.querySelector('.bx-im-compact-navigation__icon:has(.--o-notification)');
		if (notificationIcon) {
			return notificationIcon;
		}

		return container.querySelector('.bx-im-compact-navigation__items');
	}

	function setCounterValue(value) {
		if (!counterInstance) {
			return;
		}

		const total = Number(value) || 0;
		counterInstance.setValue(total);

		if (total <= 0) {
			if (typeof counterInstance.hide === 'function') {
				counterInstance.hide();
			}

			if (counterHostElement) {
				counterHostElement.style.display = 'none';
			}

			return;
		}

		if (typeof counterInstance.show === 'function') {
			counterInstance.show();
		}

		if (counterHostElement) {
			counterHostElement.style.display = '';
		}
	}

	function readBitrixTaskCounter() {
		const counterNode = document.querySelector('[data-mib-counter-id="' + CHAT_MENU_ID + '"]');
		if (!counterNode) {
			return null;
		}

		const value = parseInt(String(counterNode.textContent).replace(/\D/g, ''), 10);
		return Number.isNaN(value) ? 0 : value;
	}

	function syncCounterFromBitrix() {
		const value = readBitrixTaskCounter();
		if (value !== null) {
			setCounterValue(value);
		}
	}

	function bindPull() {
		if (pullBound) {
			return;
		}

		pullBound = true;

		BX.addCustomEvent('onPullEvent', function (moduleId, command, params) {
			if (moduleId !== 'main' || command !== 'user_counter') {
				return;
			}

			const siteId = options.siteId || BX.message('SITE_ID');
			const counters = (params && params[siteId]) || {};

			if (counters[CHAT_MENU_ID] !== undefined) {
				setCounterValue(counters[CHAT_MENU_ID]);
				return;
			}

			syncCounterFromBitrix();
		});
	}

	function watchBitrixCounter() {
		if (counterObserver) {
			return;
		}

		const counterNode = document.querySelector('[data-mib-counter-id="' + CHAT_MENU_ID + '"]');
		if (!counterNode) {
			return;
		}

		counterObserver = new MutationObserver(function () {
			syncCounterFromBitrix();
		});
		counterObserver.observe(counterNode, { childList: true, subtree: true, characterData: true });
		syncCounterFromBitrix();
	}

	function openTaskChats(event) {
		const payload = { id: CHAT_MENU_ID, event: event };

		if (BX.Event && BX.Event.EventEmitter) {
			BX.Event.EventEmitter.emit('BX.Intranet.Bitrix24.ChatMenu:onSelect', payload);
		}

		const menuItem = document.getElementById(CHAT_MENU_ITEM_ID);
		const menuButton = menuItem ? menuItem.querySelector('button.main-buttons-item-link') : null;
		if (menuButton) {
			menuButton.click();
		}
	}

	function insertAfterNotification(button, anchor) {
		if (anchor.classList && anchor.classList.contains('bx-im-compact-navigation__icon')) {
			if (anchor.nextElementSibling) {
				anchor.parentNode.insertBefore(button, anchor.nextElementSibling);
			} else {
				anchor.parentNode.appendChild(button);
			}
			return;
		}

		if (anchor.classList && anchor.classList.contains('bx-im-compact-navigation__items')) {
			const notificationIcon = anchor.querySelector('.bx-im-compact-navigation__icon:has(.--o-notification)');
			if (notificationIcon) {
				insertAfterNotification(button, notificationIcon);
				return;
			}

			anchor.insertBefore(button, anchor.firstChild);
		}
	}

	function createButton(anchor) {
		if (document.getElementById('alfalyxx-taskalarm-chat-badge')) {
			return true;
		}

		if (!CounterClass) {
			return false;
		}

		const icon = document.createElement('div');
		icon.id = 'alfalyxx-taskalarm-chat-badge';
		icon.className = 'bx-im-compact-navigation__icon --ui-hoverable alfalyxx-taskalarm-badge__icon-wrap';
		icon.setAttribute('role', 'button');
		icon.setAttribute('tabindex', '0');
		icon.title = options.messages.hint || '';
		icon.setAttribute('aria-label', options.messages.hint || '');

		icon.innerHTML = ''
			+ '<div class="ui-icon-set --o-check-list --hoverable-alt alfalyxx-taskalarm-badge__ui-icon"></div>'
			+ '<span class="alfalyxx-taskalarm-badge__counter-host"></span>';

		counterInstance = new CounterClass({
			value: Number(options.initialTotal) || 0,
			hideIfZero: true,
		});
		counterHostElement = icon.querySelector('.alfalyxx-taskalarm-badge__counter-host');
		counterInstance.renderTo(counterHostElement);
		setCounterValue(Number(options.initialTotal) || 0);

		icon.addEventListener('click', openTaskChats);
		icon.addEventListener('keydown', function (event) {
			if (event.key === 'Enter' || event.key === ' ') {
				event.preventDefault();
				openTaskChats(event);
			}
		});

		insertAfterNotification(icon, anchor);
		return true;
	}

	function tryMount() {
		const anchor = findCompactNavAnchor(options.anchorSelector);
		if (!anchor || !createButton(anchor)) {
			return false;
		}

		bindPull();
		watchBitrixCounter();
		syncCounterFromBitrix();
		return true;
	}

	function watchCompactNavigation() {
		if (mountObserver) {
			return;
		}

		const container = document.querySelector('.bx-im-compact-navigation__container');
		if (!container) {
			return;
		}

		mountObserver = new MutationObserver(function () {
			if (!document.getElementById('alfalyxx-taskalarm-chat-badge')) {
				tryMount();
			}
		});
		mountObserver.observe(container, { childList: true, subtree: true });
	}

	function startMountWatcher() {
		if (tryMount()) {
			watchCompactNavigation();
			return;
		}

		let attempts = 0;
		const timerId = setInterval(function () {
			attempts += 1;
			if (tryMount()) {
				clearInterval(timerId);
				watchCompactNavigation();
			} else if (attempts >= MOUNT_MAX_ATTEMPTS) {
				clearInterval(timerId);
			}
		}, MOUNT_INTERVAL_MS);
	}

	function resolveDependencies(modules) {
		const counterModule = (modules && modules['ui.counter']) || {};
		CounterClass = counterModule.Counter || (BX.UI && BX.UI.Counter);
	}

	function loadDependencies() {
		return BX.Runtime.loadExtension(['ui.counter', 'ui.icon-set'])
			.then(function (modules) {
				resolveDependencies(modules || {});
			})
			.catch(function (error) {
				return BX.Runtime.loadExtension('ui.counter').then(function (counterModule) {
					logWarning('ui.icon-set unavailable, fallback to ui.counter only', error);
					resolveDependencies({ 'ui.counter': counterModule || {} });
				});
			})
			.then(function () {
				if (!CounterClass) {
					throw new Error('dependencies not loaded');
				}
			});
	}

	function init(initOptions) {
		options = Object.assign({
			initialTotal: 0,
			anchorSelector: '',
			siteId: '',
			messages: { hint: 'Чаты задач' },
		}, initOptions || {});

		return loadDependencies()
			.then(function () {
				startMountWatcher();
			})
			.catch(function (error) {
				logWarning('init failed', error);
			});
	}

	exports.init = init;
})((window.BX = window.BX || {}, window.BX.Alfalyxx = window.BX.Alfalyxx || {}, window.BX.Alfalyxx.Taskalarm = window.BX.Alfalyxx.Taskalarm || {}, window.BX.Alfalyxx.Taskalarm.HeaderBadge = window.BX.Alfalyxx.Taskalarm.HeaderBadge || {}));
