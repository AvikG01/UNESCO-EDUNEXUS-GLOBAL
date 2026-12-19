/**
 * UNESCO EDUNEXUS GLOBAL — Frontend Data Integration & API Service Engine
 * Architected for seamless, zero-reload communication with Laravel 5.6 MVC Backend
 */

(function () {
    'use strict';

    // 1. Initialize Axios Client with Laravel Defaults
    const getCsrfToken = () => {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    };

    const apiClient = axios.create({
        baseURL: window.location.origin,
        timeout: 20000,
        withCredentials: true, // Preserve Laravel encrypted session cookies
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json, text/html, */*'
        }
    });

    // Request Interceptor: Dynamically attach current CSRF token
    apiClient.interceptors.request.use((config) => {
        const token = getCsrfToken();
        if (token) {
            config.headers['X-CSRF-TOKEN'] = token;
        }
        return config;
    }, (error) => {
        return Promise.reject(error);
    });

    // Response Interceptor: Standardized Error & Session Expiry Handling
    apiClient.interceptors.response.use((response) => {
        return response;
    }, (error) => {
        if (!error.response) {
            if (window.showEduToast) {
                window.showEduToast('Network connection interrupted. Please retry.', 'error', 'Network Fault');
            }
            return Promise.reject(error);
        }

        const status = error.response.status;

        if (status === 419) {
            if (window.showEduToast) {
                window.showEduToast('Session security token expired. Re-authenticating...', 'warning', 'CSRF Protection');
            }
            setTimeout(() => {
                window.location.href = '/login';
            }, 1200);
        } else if (status === 401) {
            if (window.showEduToast) {
                window.showEduToast('Session unauthenticated. Redirecting to Identity Gateway...', 'error', 'Security Guard');
            }
            setTimeout(() => {
                window.location.href = '/login';
            }, 1200);
        } else if (status === 422) {
            const data = error.response.data;
            let msg = 'Validation error occurred.';
            if (data && data.errors) {
                msg = Object.values(data.errors).flat().join(' ');
            } else if (data && data.message) {
                msg = data.message;
            }
            if (window.showEduToast) {
                window.showEduToast(msg, 'error', 'Input Validation');
            }
        } else if (status === 500) {
            if (window.showEduToast) {
                window.showEduToast('Server encountered an issue processing request.', 'error', 'Server Fault');
            }
        }

        return Promise.reject(error);
    });

    // 2. High-Level Domain API Services
    const EduAPI = {
        client: apiClient,

        // --- COURSES DOMAIN ---
        courses: {
            // Student: Apply to enroll in curriculum
            enroll: async (courseId, buttonEl) => {
                if (buttonEl) {
                    buttonEl.disabled = true;
                    buttonEl.innerHTML = '<i data-lucide="loader" class="w-4 h-4 animate-spin"></i><span>Submitting...</span>';
                    if (window.lucide) lucide.createIcons();
                }

                try {
                    await apiClient.get(`/course/${courseId}/enroll`);
                    if (window.showEduToast) {
                        window.showEduToast('Enrollment application submitted! Pending instructor review.', 'success', 'Dossier Registered');
                    }
                    if (buttonEl) {
                        buttonEl.outerHTML = `
                            <div class="px-4 py-2 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold flex items-center space-x-1.5">
                                <i data-lucide="clock" class="w-4 h-4 text-amber-600"></i>
                                <span>Application Pending Review</span>
                            </div>
                        `;
                        if (window.lucide) lucide.createIcons();
                    }
                } catch (err) {
                    if (buttonEl) {
                        buttonEl.disabled = false;
                        buttonEl.innerHTML = '<i data-lucide="send" class="w-4 h-4"></i><span>Submit Enrollment Request</span>';
                        if (window.lucide) lucide.createIcons();
                    }
                }
            },

            // Student: Mark curriculum as completed
            complete: async (courseId, buttonEl) => {
                if (buttonEl) {
                    buttonEl.disabled = true;
                    buttonEl.innerHTML = '<i data-lucide="loader" class="w-4 h-4 animate-spin"></i><span>Updating...</span>';
                    if (window.lucide) lucide.createIcons();
                }

                try {
                    await apiClient.get(`/course/${courseId}/complete`);
                    if (window.showEduToast) {
                        window.showEduToast('Curriculum requirements marked as completed! SDG-4 credential achieved.', 'success', 'Academic Milestone');
                    }
                    if (buttonEl) {
                        buttonEl.outerHTML = `
                            <div class="px-4 py-2 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center space-x-1.5">
                                <i data-lucide="award" class="w-4 h-4 text-emerald-600"></i>
                                <span>Curriculum Requirement Fulfilled (SDG-4)</span>
                            </div>
                        `;
                        if (window.lucide) lucide.createIcons();
                    }
                } catch (err) {
                    if (buttonEl) {
                        buttonEl.disabled = false;
                        buttonEl.innerHTML = '<i data-lucide="check-circle-2" class="w-4 h-4"></i><span>Mark as Completed</span>';
                        if (window.lucide) lucide.createIcons();
                    }
                }
            },

            // Student: Unenroll from curriculum
            unenroll: async (courseId, buttonEl) => {
                if (!confirm('Confirm unenrollment from this curriculum track?')) return;

                const cardEl = buttonEl ? (buttonEl.closest('.enrolled-course-card') || buttonEl.closest('[data-enrolled-course-id]')) : null;

                if (buttonEl) {
                    buttonEl.disabled = true;
                    buttonEl.innerHTML = '<i data-lucide="loader" class="w-3.5 h-3.5 animate-spin"></i><span>Withdrawing...</span>';
                    if (window.lucide) lucide.createIcons();
                }

                try {
                    await apiClient.get(`/course/${courseId}/unenroll`);
                    if (window.showEduToast) {
                        window.showEduToast('You have withdrawn from this curriculum module.', 'info', 'Curriculum Status');
                    }

                    if (cardEl) {
                        // Optimistic card removal on student dashboard
                        cardEl.style.transition = 'all 0.4s ease';
                        cardEl.style.transform = 'scale(0.95)';
                        cardEl.style.opacity = '0';
                        setTimeout(() => {
                            cardEl.remove();
                            const remaining = document.querySelectorAll('.enrolled-course-card');
                            const counter = document.querySelector('.text-3xl.font-extrabold.text-slate-900.font-mono');
                            if (counter) counter.textContent = remaining.length;
                        }, 400);
                    } else {
                        // On singlecourse page: redirect cleanly to courses catalog
                        setTimeout(() => {
                            window.location.href = '/home';
                        }, 600);
                    }
                } catch (err) {
                    if (buttonEl) {
                        buttonEl.disabled = false;
                        buttonEl.innerHTML = '<i data-lucide="user-minus" class="w-4 h-4"></i><span>Unenroll</span>';
                        if (window.lucide) lucide.createIcons();
                    }
                }
            },

            // Author/Admin: Multipart Form Upload & Publishing
            submitWithProgress: async (formEl, progressContainer, progressBar, submitBtn) => {
                const formData = new FormData(formEl);
                const actionUrl = formEl.action;
                const method = (formEl.querySelector('input[name="_method"]') ? formEl.querySelector('input[name="_method"]').value : formEl.method || 'POST').toUpperCase();

                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.dataset.originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i data-lucide="loader" class="w-4 h-4 animate-spin"></i><span>Uploading Artifacts...</span>';
                    if (window.lucide) lucide.createIcons();
                }

                if (progressContainer) {
                    progressContainer.classList.remove('hidden');
                }

                try {
                    const response = await apiClient({
                        method: method === 'PATCH' ? 'POST' : method,
                        url: actionUrl,
                        data: formData,
                        headers: {
                            'Content-Type': 'multipart/form-data'
                        },
                        onUploadProgress: (progressEvent) => {
                            if (progressEvent.total && progressBar) {
                                const percentCompleted = Math.round((progressEvent.loaded * 100) / progressEvent.total);
                                progressBar.style.width = `${percentCompleted}%`;
                                const progressText = document.getElementById('upload-progress-text');
                                if (progressText) {
                                    progressText.textContent = `${percentCompleted}%`;
                                }
                            }
                        }
                    });

                    if (window.showEduToast) {
                        window.showEduToast('Curriculum artifact successfully compiled and published!', 'success', 'Publishing Complete');
                    }
                    setTimeout(() => {
                        window.location.href = '/home';
                    }, 800);
                } catch (err) {
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = submitBtn.dataset.originalText || 'Publish';
                        if (window.lucide) lucide.createIcons();
                    }
                    if (progressContainer) {
                        progressContainer.classList.add('hidden');
                    }
                }
            }
        },

        // --- ENROLLMENTS GOVERNANCE DOMAIN ---
        enrollments: {
            approve: async (userId, courseId, rowEl) => {
                const approveBtn = rowEl ? rowEl.querySelector('[data-action="approve"]') : null;
                if (approveBtn) approveBtn.disabled = true;

                try {
                    await apiClient.get(`/dashboard/${userId}/${courseId}/approve`);
                    if (window.showEduToast) {
                        window.showEduToast('Applicant dossier approved! Student granted active curriculum access.', 'success', 'Dossier Authorized');
                    }

                    // Fluid optimistic removal
                    if (rowEl) {
                        rowEl.style.transition = 'all 0.4s ease';
                        rowEl.style.transform = 'translateX(20px)';
                        rowEl.style.opacity = '0';
                        setTimeout(() => {
                            rowEl.remove();
                            EduAPI.updateBadgeCounter();
                        }, 400);
                    }
                } catch (err) {
                    if (approveBtn) approveBtn.disabled = false;
                }
            },

            disapprove: async (userId, courseId, rowEl) => {
                if (!confirm('Confirm declination of this student enrollment application?')) return;

                const disapproveBtn = rowEl ? rowEl.querySelector('[data-action="disapprove"]') : null;
                if (disapproveBtn) disapproveBtn.disabled = true;

                try {
                    await apiClient.get(`/dashboard/${userId}/${courseId}/disapprove`);
                    if (window.showEduToast) {
                        window.showEduToast('Enrollment application declined and removed from review queue.', 'info', 'Queue Updated');
                    }

                    // Fluid optimistic removal
                    if (rowEl) {
                        rowEl.style.transition = 'all 0.4s ease';
                        rowEl.style.transform = 'translateX(-20px)';
                        rowEl.style.opacity = '0';
                        setTimeout(() => {
                            rowEl.remove();
                            EduAPI.updateBadgeCounter();
                        }, 400);
                    }
                } catch (err) {
                    if (disapproveBtn) disapproveBtn.disabled = false;
                }
            }
        },

        // --- USER GOVERNANCE DOMAIN ---
        users: {
            delete: async (userId, rowEl, userName) => {
                if (!confirm(`Are you certain you want to revoke account privileges for ${userName || 'this user'}?`)) return;

                const delBtn = rowEl ? rowEl.querySelector('[data-action="delete-user"]') : null;
                if (delBtn) delBtn.disabled = true;

                try {
                    const formData = new FormData();
                    formData.append('_method', 'DELETE');

                    await apiClient.post(`/user/${userId}`, formData);
                    if (window.showEduToast) {
                        window.showEduToast(`Account for ${userName || 'user'} successfully deleted.`, 'success', 'Directory Updated');
                    }

                    // Fluid optimistic removal
                    if (rowEl) {
                        rowEl.style.transition = 'all 0.4s ease';
                        rowEl.style.transform = 'scale(0.95)';
                        rowEl.style.opacity = '0';
                        setTimeout(() => {
                            rowEl.remove();
                            EduAPI.updateUserCountBadge();
                        }, 400);
                    }
                } catch (err) {
                    if (delBtn) delBtn.disabled = false;
                }
            }
        },

        // Helper: Dynamically recalculate badge counters without reloads
        updateBadgeCounter: () => {
            const queueItems = document.querySelectorAll('.space-y-3 > .p-4, .space-y-4 > .p-5');
            const counters = document.querySelectorAll('[data-counter="enrollments"]');
            counters.forEach(c => {
                c.textContent = queueItems.length;
            });

            if (queueItems.length === 0) {
                const parent = document.querySelector('.glass-card.rounded-3xl.p-6');
                if (parent && !parent.querySelector('.empty-queue-alert')) {
                    parent.innerHTML = `
                        <div class="text-center py-10 space-y-3 max-w-md mx-auto empty-queue-alert">
                            <div class="w-14 h-14 rounded-2xl bg-emerald-100/70 text-emerald-600 flex items-center justify-center mx-auto">
                                <i data-lucide="check-check" class="w-7 h-7"></i>
                            </div>
                            <h4 class="text-base font-bold text-slate-900">Application Queue Cleared</h4>
                            <p class="text-xs text-slate-500">All student enrollment dossiers for your courses have been processed.</p>
                        </div>
                    `;
                    if (window.lucide) lucide.createIcons();
                }
            }
        },

        updateUserCountBadge: () => {
            const rows = document.querySelectorAll('.user-row');
            const badge = document.getElementById('user-count-badge');
            if (badge) {
                badge.textContent = `${rows.length} Registered Accounts`;
            }
        }
    };

    // 3. Global DOM Auto-Binder
    document.addEventListener('DOMContentLoaded', () => {
        // Bind Student Course Actions
        document.body.addEventListener('click', (e) => {
            const enrollBtn = e.target.closest('[data-action="enroll"]');
            if (enrollBtn) {
                e.preventDefault();
                const courseId = enrollBtn.getAttribute('data-course-id');
                if (courseId) EduAPI.courses.enroll(courseId, enrollBtn);
                return;
            }

            const completeBtn = e.target.closest('[data-action="complete"]');
            if (completeBtn) {
                e.preventDefault();
                const courseId = completeBtn.getAttribute('data-course-id');
                if (courseId) EduAPI.courses.complete(courseId, completeBtn);
                return;
            }

            const unenrollBtn = e.target.closest('[data-action="unenroll"]');
            if (unenrollBtn) {
                e.preventDefault();
                const courseId = unenrollBtn.getAttribute('data-course-id');
                if (courseId) EduAPI.courses.unenroll(courseId, unenrollBtn);
                return;
            }

            // Bind Instructor Enrollment Actions
            const approveBtn = e.target.closest('[data-action="approve"]');
            if (approveBtn) {
                e.preventDefault();
                const userId = approveBtn.getAttribute('data-user-id');
                const courseId = approveBtn.getAttribute('data-course-id');
                const rowEl = approveBtn.closest('[data-enrollment-row]') || approveBtn.closest('.p-4') || approveBtn.closest('.p-5');
                if (userId && courseId) EduAPI.enrollments.approve(userId, courseId, rowEl);
                return;
            }

            const disapproveBtn = e.target.closest('[data-action="disapprove"]');
            if (disapproveBtn) {
                e.preventDefault();
                const userId = disapproveBtn.getAttribute('data-user-id');
                const courseId = disapproveBtn.getAttribute('data-course-id');
                const rowEl = disapproveBtn.closest('[data-enrollment-row]') || disapproveBtn.closest('.p-4') || disapproveBtn.closest('.p-5');
                if (userId && courseId) EduAPI.enrollments.disapprove(userId, courseId, rowEl);
                return;
            }

            // Bind Admin User Delete Action
            const deleteUserBtn = e.target.closest('[data-action="delete-user"]');
            if (deleteUserBtn) {
                e.preventDefault();
                const userId = deleteUserBtn.getAttribute('data-user-id');
                const userName = deleteUserBtn.getAttribute('data-user-name');
                const rowEl = deleteUserBtn.closest('.user-row');
                if (userId) EduAPI.users.delete(userId, rowEl, userName);
                return;
            }
        });

        // Intercept Course Form Submissions (Upload Progress Support)
        const courseForm = document.getElementById('course_create_form');
        if (courseForm) {
            courseForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const progressContainer = document.getElementById('upload-progress-container');
                const progressBar = document.getElementById('upload-progress-bar');
                const submitBtn = courseForm.querySelector('button[type="submit"]');
                EduAPI.courses.submitWithProgress(courseForm, progressContainer, progressBar, submitBtn);
            });
        }
    });

    window.EduAPI = EduAPI;
})();
