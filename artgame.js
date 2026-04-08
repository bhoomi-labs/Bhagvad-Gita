 document.addEventListener('DOMContentLoaded', function() {
                            const colors = ['#FF5252', '#FFD600', '#0F9D58', '#4285F4', '#9C27B0'];
                            const container = document.getElementById('celebration');
                            container.style.display = 'block';
                            
                            for (let i = 0; i < 50; i++) {
                                setTimeout(() => {
                                    const confetti = document.createElement('div');
                                    confetti.style.position = 'absolute';
                                    confetti.style.left = Math.random() * 100 + 'vw';
                                    confetti.style.top = '-20px';
                                    confetti.style.width = '10px';
                                    confetti.style.height = '10px';
                                    confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                                    confetti.style.borderRadius = '50%';
                                    confetti.style.animation = 'fall linear ' + (Math.random() * 3 + 2) + 's forwards';
                                    container.appendChild(confetti);
                                    
                                    setTimeout(() => {
                                        confetti.remove();
                                    }, 3000);
                                }, i * 100);
                            }
                        });