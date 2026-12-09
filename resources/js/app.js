import { initIcons } from './modules/icons';
import { initPageCurtains } from './modules/curtains';
import {
    initAuthSwitcher,
    initCountUpNumbers,
    initMotion,
    initSpaceCategoryFilter,
} from './modules/motion';
import { initBookingCalculatorAndSlots } from './modules/booking';
import {
    initAuthHelpers,
    initConfirmModal,
    initFlashToast,
    initFormSubmitState,
    initImageUploadPreview,
    initMobileMenu,
    initRejectModal,
    initRupiahPreview,
    initTicketModal,
    initUserMenu,
} from './modules/ui';

document.addEventListener('DOMContentLoaded', () => {
    initIcons();
    initPageCurtains();
    initMotion();
    initCountUpNumbers();
    initSpaceCategoryFilter();
    initAuthSwitcher();
    initMobileMenu();
    initUserMenu();
    initBookingCalculatorAndSlots();
    initImageUploadPreview();
    initRupiahPreview();
    initConfirmModal();
    initRejectModal();
    initTicketModal();
    initFlashToast();
    initFormSubmitState();
    initAuthHelpers();
});
