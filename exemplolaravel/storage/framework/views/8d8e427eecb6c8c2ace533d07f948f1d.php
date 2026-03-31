<div class="bg-success d-flex align-items-center justify-content-center vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">

                <div class="card border-0 shadow-lg p-4 rounded-4">
                    <div class="text-center mb-4">
                        <div class="bg-light d-inline-block p-3 rounded-circle mb-3 bg-white ">
                            <img width="30%" src="./img/possivel-logo-1-1 (1).jpg">
                        </div>
                        <h2 class="fw-bold m-0">SysPecu</h2>
                        <p>insira o login</p>
                    </div>
                    <!--[if BLOCK]><![endif]--><?php if(session()->has('error')): ?>
                        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
                    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-func" role="tabpanel">

                            <form wire:submit.prevent='login'>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">email do Funcionário</label>
                                    <input wire:model='email' type="email" id="email"
                                        class="form-control bg-light border-0 py-2" placeholder="Ex: Email">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">Senha</label>
                                    <input type="password" class="form-control bg-light border-0 py-2"
                                        wire:model='password' placeholder="Digite sua senha">
                                </div>
                                <button type="submit" class="btn btn-success w-100 py-2 fw-bold mb-3">Entrar</button>
                            </form>
                        </div>
                        <div class="tab-pane fade" id="pills-admin" role="tabpanel">
                        </div>
                    </div>
                    <div class="text-center">
                        <a href="./recuperar.html" class="text-muted text-decoration-none small">Esqueceu a senha?</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\Users\Aluno\exemplolaravel\resources\views/livewire/auth/login.blade.php ENDPATH**/ ?>