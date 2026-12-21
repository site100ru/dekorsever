<section id="quiz" class="quiz-section bg-light py-5">
	<div class="container">

		<!-- Заголовок секции -->
		<div class="row justify-content-center">
			<div class="col-12">
				<div class="section-title-wrapper text-center mb-5">
					<h2 class="section-title">Узнайте примерную стоимость вашей кухни</h2>
					<p class="section-subtitle">Ответьте на 7 коротких вопросов</p>
					<img class="img-fluid" src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/section-title-dec.svg" style="margin-bottom: 60px;" />
				</div>
			</div>
		</div>

		<!-- Карточка квиза -->
		<div class="quiz-question-container">
			<div class="row">

				<!-- col-xl-8 — вопросы -->
				<div class="col-12 col-xl-8">


					<!-- ВОПРОС 1 — Планировка -->
					<div id="question-1-kitchen">
						<h3 class="quiz-section-subtitle mb-4"><span>1/7</span> Какую планировку кухни Вы хотите?</h3>

						<div class="row quiz-questions-container">
							<div class="col-6 col-sm-4 col-xl-3">
								<label class="option_item mb-3" for="answer-1-kitchen-1">
									<input type="radio" id="answer-1-kitchen-1" name="question-1-kitchen" class="checkbox" value="Прямая" />
									<div class="option_inner">
										<div class="shadow-wrapper">
											<div class="shadow-wrapper-decoration"></div>
										</div>
										<img alt="Кухня с серыми матовыми фасадами без ручек, чёрной вытяжкой и открытыми полками у окна" loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/img/2-kitchen-1.webp" style="width:100%" />
									</div>
								</label>
								<h6 class="quiz-section-h3 mb-4">Прямая</h6>
							</div>
							<div class="col-6 col-sm-4 col-xl-3">
								<label class="option_item mb-3" for="answer-1-kitchen-2">
									<input type="radio" id="answer-1-kitchen-2" name="question-1-kitchen" class="checkbox" value="Угловая" />
									<div class="option_inner">
										<div class="shadow-wrapper">
											<div class="shadow-wrapper-decoration"></div>
										</div>
										<img alt="П-образная кухня с бежевыми фасадами без ручек и обеденным столом в небольшой комнате" loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/img/2-kitchen-2.webp" style="width:100%" />
									</div>
								</label>
								<h6 class="quiz-section-h3 mb-4">Угловая</h6>
							</div>
							<div class="col-6 col-sm-4 col-xl-3">
								<label class="option_item mb-3" for="answer-1-kitchen-3">
									<input type="radio" id="answer-1-kitchen-3" name="question-1-kitchen" class="checkbox" value="П-образная" />
									<div class="option_inner">
										<div class="shadow-wrapper">
											<div class="shadow-wrapper-decoration"></div>
										</div>
										<img alt="Узкая кухня-коридор со светлыми фасадами, верхними шкафами под дерево и встроенной техникой" loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/img/2-kitchen-3.webp" style="width:100%" />
									</div>
								</label>
								<h6 class="quiz-section-h3 mb-4">П-образная</h6>
							</div>
						</div>

						<div class="row align-items-center mt-4 g-3">
							<div class="col-12 col-sm">
								<div class="d-flex align-items-center gap-3">
									<div class="progress-title flex-shrink-0">Готово:</div>
									<div class="progress flex-grow-1" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
										<div class="progress-bar" style="width: 0%"></div>
									</div>
								</div>
							</div>
							<div class="col-12 col-sm-auto d-flex gap-2">
								<button type="button" class="btn btn-back flex-shrink-0" disabled style="opacity: 0.5; cursor: not-allowed;">
									<svg width="12" height="5" viewBox="0 0 12 5" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path style="fill:#D9D9D9" d="M2.15961 4.22398C1.82894 3.82932 1.48228 3.48798 1.11961 3.19998C0.76761 2.90132 0.394276 2.65598 -0.00039053 2.46398V1.77598C0.788943 1.37065 1.50894 0.778651 2.15961 -1.62125e-05H3.39161C3.27428 0.309317 3.13561 0.602651 2.97561 0.879984C2.82628 1.14665 2.66628 1.40265 2.49561 1.64798V2.59198C2.66628 2.81598 2.82628 3.06665 2.97561 3.34398C3.13561 3.61065 3.27428 3.90398 3.39161 4.22398H2.15961ZM2.39961 2.76798L2.41561 1.45598H11.1996V2.76798H2.39961Z" />
									</svg>
								</button>
								<input type="button" id="btn-next-question-1-kitchen" value="Следующий" class="btn btn-corporate-color-1 flex-grow-1" />
							</div>
						</div>
					</div>
					<!-- /ВОПРОС 1 -->


					<!-- ВОПРОС 2 — Особенности -->
					<div id="question-2-kitchen" style="display:none;">
						<h3 class="quiz-section-subtitle mb-4"><span>2/7</span> Какие дополнительные особенности кухни Вы хотите?</h3>

						<div class="row quiz-questions-container">
							<div class="col-6 col-sm-4 col-xl-3">
								<label class="option_item mb-3" for="answer-2-kitchen-1">
									<input type="checkbox" id="answer-2-kitchen-1" name="answer-2-kitchen-1" class="checkbox" value="Барная стойка" />
									<div class="option_inner">
										<div class="shadow-wrapper">
											<div class="shadow-wrapper-decoration"></div>
										</div>
										<img alt="Кухня с белым островом, барными стульями и открытыми деревянными полками" loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/img/3-kitchen-1.webp" style="width:100%" />
									</div>
								</label>
								<h6 class="quiz-section-h3 mb-4">Барная стойка</h6>
							</div>
							<div class="col-6 col-sm-4 col-xl-3">
								<label class="option_item mb-3" for="answer-2-kitchen-2">
									<input type="checkbox" id="answer-2-kitchen-2" name="answer-2-kitchen-2" class="checkbox" value="Островок" />
									<div class="option_inner">
										<div class="shadow-wrapper">
											<div class="shadow-wrapper-decoration"></div>
										</div>
										<img alt="Кухня-остров с белыми фасадами, деревянной столешницей и подсветкой фартука" loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/img/3-kitchen-2.webp" style="width:100%" />
									</div>
								</label>
								<h6 class="quiz-section-h3 mb-4">Островок</h6>
							</div>
							<div class="col-6 col-sm-4 col-xl-3">
								<label class="option_item mb-3" for="answer-2-kitchen-3">
									<input type="checkbox" id="answer-2-kitchen-3" name="answer-2-kitchen-3" class="checkbox" value="Высота до потолка" />
									<div class="option_inner">
										<div class="shadow-wrapper">
											<div class="shadow-wrapper-decoration"></div>
										</div>
										<img alt="Светлая угловая кухня с верхними шкафами под дерево и обеденной группой из дерева" loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/img/3-kitchen-3.webp" style="width:100%" />
									</div>
								</label>
								<h6 class="quiz-section-h3 mb-4">Высота до потолка</h6>
							</div>
						</div>

						<div class="row align-items-center mt-4 g-3">
							<div class="col-12 col-sm">
								<div class="d-flex align-items-center gap-3">
									<div class="progress-title flex-shrink-0">Готово:</div>
									<div class="progress flex-grow-1" role="progressbar" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100">
										<div class="progress-bar" style="width: 15%">15%</div>
									</div>
								</div>
							</div>
							<div class="col-12 col-sm-auto d-flex gap-2">
								<button type="button" class="btn btn-back flex-shrink-0" data-prev="question-1-kitchen">
									<svg width="12" height="5" viewBox="0 0 12 5" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M2.15961 4.22398C1.82894 3.82932 1.48228 3.48798 1.11961 3.19998C0.76761 2.90132 0.394276 2.65598 -0.00039053 2.46398V1.77598C0.788943 1.37065 1.50894 0.778651 2.15961 -1.62125e-05H3.39161C3.27428 0.309317 3.13561 0.602651 2.97561 0.879984C2.82628 1.14665 2.66628 1.40265 2.49561 1.64798V2.59198C2.66628 2.81598 2.82628 3.06665 2.97561 3.34398C3.13561 3.61065 3.27428 3.90398 3.39161 4.22398H2.15961ZM2.39961 2.76798L2.41561 1.45598H11.1996V2.76798H2.39961Z" fill="#D9D9D9" />
									</svg>
								</button>
								<input type="button" id="btn-next-question-2-kitchen" value="Следующий" class="btn btn-corporate-color-1 flex-grow-1" />
							</div>
						</div>
					</div>
					<!-- /ВОПРОС 2 -->


					<!-- ВОПРОС 3 — Размеры -->
					<div id="question-3-kitchen" style="display:none;">
						<h3 class="quiz-section-subtitle mb-4"><span>3/7</span> Укажите предполагаемые размеры кухни</h3>

						<div class="quiz-questions-container">
							<div class="row">
								<div class="col-12">
									<label for="kitchen-size" class="mb-3">Опишите своими словами размеры кухни, чтобы мы могли учесть все особенности и предложить наиболее точный расчет.</label>
									<textarea class="form-control form-control-textarea" id="kitchen-size" name="kitchen-size" rows="3" placeholder="Например: 5 на 3 м или 3,3 м, барная стойка 1 м на 0.7 м или высота верхних шкафов 0.7 м и т.п."></textarea>
								</div>
							</div>
						</div>

						<div class="row align-items-center mt-4 g-3">
							<div class="col-12 col-sm">
								<div class="d-flex align-items-center gap-3">
									<div class="progress-title flex-shrink-0">Готово:</div>
									<div class="progress flex-grow-1" role="progressbar" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">
										<div class="progress-bar" style="width: 30%">30%</div>
									</div>
								</div>
							</div>
							<div class="col-12 col-sm-auto d-flex gap-2">
								<button type="button" class="btn btn-back flex-shrink-0" data-prev="question-2-kitchen">
									<svg width="12" height="5" viewBox="0 0 12 5" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M2.15961 4.22398C1.82894 3.82932 1.48228 3.48798 1.11961 3.19998C0.76761 2.90132 0.394276 2.65598 -0.00039053 2.46398V1.77598C0.788943 1.37065 1.50894 0.778651 2.15961 -1.62125e-05H3.39161C3.27428 0.309317 3.13561 0.602651 2.97561 0.879984C2.82628 1.14665 2.66628 1.40265 2.49561 1.64798V2.59198C2.66628 2.81598 2.82628 3.06665 2.97561 3.34398C3.13561 3.61065 3.27428 3.90398 3.39161 4.22398H2.15961ZM2.39961 2.76798L2.41561 1.45598H11.1996V2.76798H2.39961Z" fill="#D9D9D9" />
									</svg>
								</button>
								<input type="button" id="btn-next-question-3-kitchen" value="Следующий" class="btn btn-corporate-color-1 flex-grow-1" />
							</div>
						</div>
					</div>
					<!-- /ВОПРОС 3 -->


					<!-- ВОПРОС 4 — Стиль -->
					<div id="question-4-kitchen" style="display:none;">
						<h3 class="quiz-section-subtitle mb-4"><span>4/7</span> Какой стиль кухни Вы рассматриваете?</h3>

						<div class="row quiz-questions-container">
							<div class="col-6 col-sm-4 col-xl-3">
								<label class="option_item mb-3" for="answer-4-kitchen-1">
									<input type="radio" id="answer-4-kitchen-1" name="question-4-kitchen" class="checkbox" value="Современный" />
									<div class="option_inner">
										<div class="shadow-wrapper">
											<div class="shadow-wrapper-decoration"></div>
										</div>
										<img alt="Кухня с тёмно-серыми фасадами и подсветкой столешницы, на переднем плане чашка на тарелке" loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/img/5-kitchen-1.webp" style="width:100%" />
									</div>
								</label>
								<h6 class="quiz-section-h3 mb-4">Современный</h6>
							</div>
							<div class="col-6 col-sm-4 col-xl-3">
								<label class="option_item mb-3" for="answer-4-kitchen-2">
									<input type="radio" id="answer-4-kitchen-2" name="question-4-kitchen" class="checkbox" value="Классический" />
									<div class="option_inner">
										<div class="shadow-wrapper">
											<div class="shadow-wrapper-decoration"></div>
										</div>
										<img alt="Угловая белая кухня в классическом стиле со стеклянными витринами, деревянной столешницей и духовкой" loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/img/5-kitchen-2.webp" style="width:100%" />
									</div>
								</label>
								<h6 class="quiz-section-h3 mb-4">Классический</h6>
							</div>
							<div class="col-6 col-sm-4 col-xl-3">
								<label class="option_item mb-3" for="answer-4-kitchen-3">
									<input type="radio" id="answer-4-kitchen-3" name="question-4-kitchen" class="checkbox" value="Лофт" />
									<div class="option_inner">
										<div class="shadow-wrapper">
											<div class="shadow-wrapper-decoration"></div>
										</div>
										<img alt="Тёмная кухня с матовыми фасадами, фартуком под дерево и подвесными лампами над барным столом" loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/img/5-kitchen-3.webp" style="width:100%" />
									</div>
								</label>
								<h6 class="quiz-section-h3 mb-4">Лофт</h6>
							</div>
							<div class="col-6 col-sm-4 col-xl-3">
								<label class="option_item mb-3" for="answer-4-kitchen-4">
									<input type="radio" id="answer-4-kitchen-4" name="question-4-kitchen" class="checkbox" value="Пока не знаю (нужна консультация)" />
									<div class="option_inner">
										<div class="shadow-wrapper">
											<div class="shadow-wrapper-decoration"></div>
										</div>
										<img alt="Вариант ответа в квизе: пока не знаю, нужна консультация по кухне" loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/img/5-kitchen-4.webp" style="width:100%" />
									</div>
								</label>
								<h6 class="quiz-section-h3 mb-4">Пока не знаю<br />(нужна консультация)</h6>
							</div>
						</div>

						<div class="row align-items-center mt-4 g-3">
							<div class="col-12 col-sm">
								<div class="d-flex align-items-center gap-3">
									<div class="progress-title flex-shrink-0">Готово:</div>
									<div class="progress flex-grow-1" role="progressbar" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100">
										<div class="progress-bar" style="width: 45%">45%</div>
									</div>
								</div>
							</div>
							<div class="col-12 col-sm-auto d-flex gap-2">
								<button type="button" class="btn btn-back flex-shrink-0" data-prev="question-3-kitchen">
									<svg width="12" height="5" viewBox="0 0 12 5" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M2.15961 4.22398C1.82894 3.82932 1.48228 3.48798 1.11961 3.19998C0.76761 2.90132 0.394276 2.65598 -0.00039053 2.46398V1.77598C0.788943 1.37065 1.50894 0.778651 2.15961 -1.62125e-05H3.39161C3.27428 0.309317 3.13561 0.602651 2.97561 0.879984C2.82628 1.14665 2.66628 1.40265 2.49561 1.64798V2.59198C2.66628 2.81598 2.82628 3.06665 2.97561 3.34398C3.13561 3.61065 3.27428 3.90398 3.39161 4.22398H2.15961ZM2.39961 2.76798L2.41561 1.45598H11.1996V2.76798H2.39961Z" fill="#D9D9D9" />
									</svg>
								</button>
								<input type="button" id="btn-next-question-4-kitchen" value="Следующий" class="btn btn-corporate-color-1 flex-grow-1" />
							</div>
						</div>
					</div>
					<!-- /ВОПРОС 4 -->


					<!-- ВОПРОС 5 — Материал фасада -->
					<div id="question-5-kitchen" style="display:none;">
						<h3 class="quiz-section-subtitle mb-4"><span>5/7</span> Какой материал фасада Вы рассматриваете?</h3>

						<div class="row quiz-questions-container">
							<div class="col-6 col-sm-4 col-xl-3">
								<label class="option_item mb-3" for="answer-5-kitchen-1">
									<input type="radio" id="answer-5-kitchen-1" name="question-5-kitchen" class="checkbox" value="ЛДСП" />
									<div class="option_inner">
										<div class="shadow-wrapper">
											<div class="shadow-wrapper-decoration"></div>
										</div>
										<img alt="Образец декора фасада под тёплое натуральное дерево с выраженной текстурой" loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/img/6-kitchen-1.webp" style="width:100%" />
									</div>
								</label>
								<h6 class="quiz-section-h3 mb-4">ЛДСП</h6>
							</div>
							<div class="col-6 col-sm-4 col-xl-3">
								<label class="option_item mb-3" for="answer-5-kitchen-2">
									<input type="radio" id="answer-5-kitchen-2" name="question-5-kitchen" class="checkbox" value="МДФ" />
									<div class="option_inner">
										<div class="shadow-wrapper">
											<div class="shadow-wrapper-decoration"></div>
										</div>
										<img alt="Образец декора фасада под светлый дуб с ровным вертикальным рисунком" loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/img/6-kitchen-2.webp" style="width:100%" />
									</div>
								</label>
								<h6 class="quiz-section-h3 mb-4">МДФ</h6>
							</div>
							<div class="col-6 col-sm-4 col-xl-3">
								<label class="option_item mb-3" for="answer-5-kitchen-3">
									<input type="radio" id="answer-5-kitchen-3" name="question-5-kitchen" class="checkbox" value="Эмаль" />
									<div class="option_inner">
										<div class="shadow-wrapper">
											<div class="shadow-wrapper-decoration"></div>
										</div>
										<img alt="Образец матового фасада бежевого цвета без рисунка" loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/img/6-kitchen-3.webp" style="width:100%" />
									</div>
								</label>
								<h6 class="quiz-section-h3 mb-4">Эмаль</h6>
							</div>
							<div class="col-6 col-sm-4 col-xl-3">
								<label class="option_item mb-3" for="answer-5-kitchen-4">
									<input type="radio" id="answer-5-kitchen-4" name="question-5-kitchen" class="checkbox" value="Шпон" />
									<div class="option_inner">
										<div class="shadow-wrapper">
											<div class="shadow-wrapper-decoration"></div>
										</div>
										<img alt="Образец шпона дуба для фасадов с тёплым золотистым рисунком древесины" loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/img/6-kitchen-4.webp" style="width:100%" />
									</div>
								</label>
								<h6 class="quiz-section-h3 mb-4">Шпон</h6>
							</div>
							<div class="col-6 col-sm-4 col-xl-3">
								<label class="option_item mb-3" for="answer-5-kitchen-5">
									<input type="radio" id="answer-5-kitchen-5" name="question-5-kitchen" class="checkbox" value="Пластик" />
									<div class="option_inner">
										<div class="shadow-wrapper">
											<div class="shadow-wrapper-decoration"></div>
										</div>
										<img alt="Образец матового серого покрытия фасада с мелкой фактурой" loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/img/6-kitchen-5.webp" style="width:100%" />
									</div>
								</label>
								<h6 class="quiz-section-h3 mb-4">Пластик</h6>
							</div>
							<div class="col-6 col-sm-4 col-xl-3">
								<label class="option_item mb-3" for="answer-5-kitchen-6">
									<input type="radio" id="answer-5-kitchen-6" name="question-5-kitchen" class="checkbox" value="AGT" />
									<div class="option_inner">
										<div class="shadow-wrapper">
											<div class="shadow-wrapper-decoration"></div>
										</div>
										<img alt="Образец декора под серо-коричневое дерево с горизонтальной фактурой" loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/img/6-kitchen-6.webp" style="width:100%" />
									</div>
								</label>
								<h6 class="quiz-section-h3 mb-4">AGT</h6>
							</div>
							<div class="col-6 col-sm-4 col-xl-3">
								<label class="option_item mb-3" for="answer-5-kitchen-7">
									<input type="radio" id="answer-5-kitchen-7" name="question-5-kitchen" class="checkbox" value="Массив" />
									<div class="option_inner">
										<div class="shadow-wrapper">
											<div class="shadow-wrapper-decoration"></div>
										</div>
										<img alt="Образец фасада из тёмного вишнёвого дерева с классической рамочной фрезеровкой" loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/img/6-kitchen-7.webp" style="width:100%" />
									</div>
								</label>
								<h6 class="quiz-section-h3 mb-4">Массив</h6>
							</div>
							<div class="col-6 col-sm-4 col-xl-3">
								<label class="option_item mb-3" for="answer-5-kitchen-8">
									<input type="radio" id="answer-5-kitchen-8" name="question-5-kitchen" class="checkbox" value="Пока не знаю (нужна консультация)" />
									<div class="option_inner">
										<div class="shadow-wrapper">
											<div class="shadow-wrapper-decoration"></div>
										</div>
										<img alt="Вариант ответа в квизе: пока не знаю, нужна консультация по кухне" loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/img/6-kitchen-8.webp" style="width:100%" />
									</div>
								</label>
								<h6 class="quiz-section-h3 mb-4">Пока не знаю<br />(нужна консультация)</h6>
							</div>
						</div>

						<div class="row align-items-center mt-4 g-3">
							<div class="col-12 col-sm">
								<div class="d-flex align-items-center gap-3">
									<div class="progress-title flex-shrink-0">Готово:</div>
									<div class="progress flex-grow-1" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100">
										<div class="progress-bar" style="width: 60%">60%</div>
									</div>
								</div>
							</div>
							<div class="col-12 col-sm-auto d-flex gap-2">
								<button type="button" class="btn btn-back flex-shrink-0" data-prev="question-4-kitchen">
									<svg width="12" height="5" viewBox="0 0 12 5" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M2.15961 4.22398C1.82894 3.82932 1.48228 3.48798 1.11961 3.19998C0.76761 2.90132 0.394276 2.65598 -0.00039053 2.46398V1.77598C0.788943 1.37065 1.50894 0.778651 2.15961 -1.62125e-05H3.39161C3.27428 0.309317 3.13561 0.602651 2.97561 0.879984C2.82628 1.14665 2.66628 1.40265 2.49561 1.64798V2.59198C2.66628 2.81598 2.82628 3.06665 2.97561 3.34398C3.13561 3.61065 3.27428 3.90398 3.39161 4.22398H2.15961ZM2.39961 2.76798L2.41561 1.45598H11.1996V2.76798H2.39961Z" fill="#D9D9D9" />
									</svg>
								</button>
								<input type="button" id="btn-next-question-5-kitchen" value="Следующий" class="btn btn-corporate-color-1 flex-grow-1" />
							</div>
						</div>
					</div>
					<!-- /ВОПРОС 5 -->


					<!-- ВОПРОС 6 — Бюджет -->
					<div id="question-6-kitchen" style="display:none;">
						<h3 class="quiz-section-subtitle mb-4"><span>6/7</span> Какой бюджет Вы планируете?</h3>

						<div class="row quiz-questions-container">
							<div class="col-12 col-md-6">
								<label class="d-flex quiz-chek gap-3 mb-3" for="answer-6-kitchen-1">
									<div class="option_item">
										<input type="radio" id="answer-6-kitchen-1" name="question-6-kitchen" class="checkbox" value="До 150 тыс. руб." />
										<div class="option_inner text-start">
											<div class="shadow-wrapper-box"></div>
											<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/ico/checkbox.svg" />
										</div>
									</div>
									<h6 class="quiz-section-h3 mb-0">До 150 тыс. руб.</h6>
								</label>
								<label class="d-flex quiz-chek gap-3 mb-3" for="answer-6-kitchen-2">
									<div class="option_item">
										<input type="radio" id="answer-6-kitchen-2" name="question-6-kitchen" class="checkbox" value="150 — 200 тыс. руб." />
										<div class="option_inner text-start">
											<div class="shadow-wrapper-box"></div>
											<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/ico/checkbox.svg" />
										</div>
									</div>
									<h6 class="quiz-section-h3 mb-0">150 — 200 тыс. руб.</h6>
								</label>
								<label class="d-flex quiz-chek gap-3 mb-3" for="answer-6-kitchen-3">
									<div class="option_item">
										<input type="radio" id="answer-6-kitchen-3" name="question-6-kitchen" class="checkbox" value="200 — 300 тыс. руб." />
										<div class="option_inner text-start">
											<div class="shadow-wrapper-box"></div>
											<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/ico/checkbox.svg" />
										</div>
									</div>
									<h6 class="quiz-section-h3 mb-0">200 — 300 тыс. руб.</h6>
								</label>
							</div>
							<div class="col-12 col-md-6">
								<label class="d-flex quiz-chek gap-3 mb-3" for="answer-6-kitchen-4">
									<div class="option_item">
										<input type="radio" id="answer-6-kitchen-4" name="question-6-kitchen" class="checkbox" value="300 — 500 тыс. руб." />
										<div class="option_inner text-start">
											<div class="shadow-wrapper-box"></div>
											<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/ico/checkbox.svg" />
										</div>
									</div>
									<h6 class="quiz-section-h3 mb-0">300 — 500 тыс. руб.</h6>
								</label>
								<label class="d-flex quiz-chek gap-3 mb-3" for="answer-6-kitchen-5">
									<div class="option_item">
										<input type="radio" id="answer-6-kitchen-5" name="question-6-kitchen" class="checkbox" value="Более 500 тыс. руб." />
										<div class="option_inner text-start">
											<div class="shadow-wrapper-box"></div>
											<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/ico/checkbox.svg" />
										</div>
									</div>
									<h6 class="quiz-section-h3 mb-0">Более 500 тыс. руб.</h6>
								</label>
								<label class="d-flex quiz-chek gap-3 mb-3" for="answer-6-kitchen-6">
									<div class="option_item">
										<input type="radio" id="answer-6-kitchen-6" name="question-6-kitchen" class="checkbox" value="Пока не определился" />
										<div class="option_inner text-start">
											<div class="shadow-wrapper-box"></div>
											<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/ico/checkbox.svg" />
										</div>
									</div>
									<h6 class="quiz-section-h3 mb-0">Пока не определился</h6>
								</label>
							</div>
						</div>

						<div class="row align-items-center mt-4 g-3">
							<div class="col-12 col-sm">
								<div class="d-flex align-items-center gap-3">
									<div class="progress-title flex-shrink-0">Готово:</div>
									<div class="progress flex-grow-1" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">
										<div class="progress-bar" style="width: 75%">75%</div>
									</div>
								</div>
							</div>
							<div class="col-12 col-sm-auto d-flex gap-2">
								<button type="button" class="btn btn-back flex-shrink-0" data-prev="question-5-kitchen">
									<svg width="12" height="5" viewBox="0 0 12 5" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M2.15961 4.22398C1.82894 3.82932 1.48228 3.48798 1.11961 3.19998C0.76761 2.90132 0.394276 2.65598 -0.00039053 2.46398V1.77598C0.788943 1.37065 1.50894 0.778651 2.15961 -1.62125e-05H3.39161C3.27428 0.309317 3.13561 0.602651 2.97561 0.879984C2.82628 1.14665 2.66628 1.40265 2.49561 1.64798V2.59198C2.66628 2.81598 2.82628 3.06665 2.97561 3.34398C3.13561 3.61065 3.27428 3.90398 3.39161 4.22398H2.15961ZM2.39961 2.76798L2.41561 1.45598H11.1996V2.76798H2.39961Z" fill="#D9D9D9" />
									</svg>
								</button>
								<input type="button" id="btn-next-question-6-kitchen" value="Следующий" class="btn btn-corporate-color-1 flex-grow-1" />
							</div>
						</div>
					</div>
					<!-- /ВОПРОС 6 -->


					<!-- ВОПРОС 7 — Подарок -->
					<div id="question-7-kitchen" style="display:none;">
						<h3 class="quiz-section-subtitle mb-4"><span>7/7</span> Какой подарок Вы хотите получить в случае заказа?</h3>

						<div class="row quiz-questions-container">
							<div class="col-6 col-sm-4 col-xl-3">
								<label class="option_item mb-3" for="answer-7-kitchen-1">
									<input type="radio" id="answer-7-kitchen-1" name="question-7-kitchen" class="checkbox" value="Дополнительная скидка 10%" />
									<div class="option_inner">
										<div class="shadow-wrapper">
											<div class="shadow-wrapper-decoration"></div>
										</div>
										<img alt="Серая кухня с матовыми фасадами без ручек и подсветкой, вид вдоль рабочей зоны у окна" loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/img/7-kitchen-1.webp" style="width:100%" />
									</div>
								</label>
								<h6 class="quiz-section-h3 mb-4">Дополнительная скидка 10%</h6>
							</div>
							<div class="col-6 col-sm-4 col-xl-3">
								<label class="option_item mb-3" for="answer-7-kitchen-2">
									<input type="radio" id="answer-7-kitchen-2" name="question-7-kitchen" class="checkbox" value="Беспроцентная рассрочка на 6 месяцев" />
									<div class="option_inner">
										<div class="shadow-wrapper">
											<div class="shadow-wrapper-decoration"></div>
										</div>
										<img alt="Кухня с тёмными фасадами, фартуком под дерево и подвесными лампами над обеденным столом" loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/img/7-kitchen-2.webp" style="width:100%" />
									</div>
								</label>
								<h6 class="quiz-section-h3 mb-4">Беспроцентная рассрочка на 6 месяцев</h6>
							</div>
							<div class="col-6 col-sm-4 col-xl-3">
								<label class="option_item mb-3" for="answer-7-kitchen-3">
									<input type="radio" id="answer-7-kitchen-3" name="question-7-kitchen" class="checkbox" value="Скидка 15% на заказ шкафа в течении года" />
									<div class="option_inner">
										<div class="shadow-wrapper">
											<div class="shadow-wrapper-decoration"></div>
										</div>
										<img alt="Шкаф в спальне с фасадами под светлое дерево, чёрными ручками и подсвеченными открытыми полками" loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/img/7-kitchen-3.webp" style="width:100%" />
									</div>
								</label>
								<h6 class="quiz-section-h3 mb-4">Скидка 15% на заказ шкафа в течении года</h6>
							</div>
						</div>

						<div class="row align-items-center mt-4 g-3">
							<div class="col-12 col-sm">
								<div class="d-flex align-items-center gap-3">
									<div class="progress-title flex-shrink-0">Готово:</div>
									<div class="progress flex-grow-1" role="progressbar" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100">
										<div class="progress-bar" style="width: 90%">90%</div>
									</div>
								</div>
							</div>
							<div class="col-12 col-sm-auto d-flex gap-2">
								<button type="button" class="btn btn-back flex-shrink-0" data-prev="question-6-kitchen">
									<svg width="12" height="5" viewBox="0 0 12 5" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path d="M2.15961 4.22398C1.82894 3.82932 1.48228 3.48798 1.11961 3.19998C0.76761 2.90132 0.394276 2.65598 -0.00039053 2.46398V1.77598C0.788943 1.37065 1.50894 0.778651 2.15961 -1.62125e-05H3.39161C3.27428 0.309317 3.13561 0.602651 2.97561 0.879984C2.82628 1.14665 2.66628 1.40265 2.49561 1.64798V2.59198C2.66628 2.81598 2.82628 3.06665 2.97561 3.34398C3.13561 3.61065 3.27428 3.90398 3.39161 4.22398H2.15961ZM2.39961 2.76798L2.41561 1.45598H11.1996V2.76798H2.39961Z" fill="#D9D9D9" />
									</svg>
								</button>
								<input type="button" id="btn-next-question-7-kitchen" value="Следующий" class="btn btn-corporate-color-1 flex-grow-1" />
							</div>
						</div>
					</div>
					<!-- /ВОПРОС 7 -->


					<!-- ФИНАЛЬНЫЙ ЭКРАН -->
					<div id="question-final" style="display:none;">
						<h3 class="quiz-section-subtitle mb-4">Куда отправить расчет?</h3>

						<form action="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/mails/kitchen-quiz.php" id="quiz" method="post" name="quiz" class="form">
							<div class="loader-box"><span class="loader"></span></div>
							<input type="hidden" name="form-source" value="quiz-kitchen" />
							<input type="hidden" name="button-context" value="quiz-configurator-kitchen" />
							<input type="hidden" name="form-branch" value="kitchen" />
							<input type="hidden" id="g-recaptcha-response-quiz" name="g-recaptcha-response">

							<div class="quiz-questions-container">
								<div class="row align-items-center mb-3">
									<div class="col-12 col-md-6 col-lg-4 mb-3">
										<label class="option_item" for="answer-final-1">
											<div class="d-flex quiz-chek gap-2 align-items-center">
												<input type="checkbox" id="answer-final-1" name="answer-final-1" class="checkbox" value="Отправить в Telegram" />
												<div class="option_inner text-start">
													<div class="shadow-wrapper-box"></div>
													<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/ico/checkbox.svg" />
												</div>
												<img src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/ico/telegram-icons.svg" class="qize-feedback-icons" />
												<h6 class="quiz-section-h3 mb-0">Отправить в&nbsp;Telegram</h6>
											</div>
										</label>
									</div>
									<div class="col-12 col-md-6 col-lg-4 mb-3">
										<label class="option_item" for="answer-final-2">
											<div class="d-flex quiz-chek gap-2 align-items-center">
												<input type="checkbox" id="answer-final-2" name="answer-final-2" class="checkbox" value="Отправить в WhatsApp" />
												<div class="option_inner text-start">
													<div class="shadow-wrapper-box"></div>
													<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/ico/checkbox.svg" />
												</div>
												<img src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/ico/wa-icons.svg" class="qize-feedback-icons" />
												<h6 class="quiz-section-h3 mb-0">Отправить в&nbsp;WhatsApp</h6>
											</div>
										</label>
									</div>
									<div class="col-12 col-md-6 col-lg-4 mb-3">
										<label class="option_item" for="answer-final-3">
											<div class="d-flex quiz-chek gap-2 align-items-center">
												<input type="checkbox" id="answer-final-3" name="answer-final-3" class="checkbox" value="Отправить в Мах" />
												<div class="option_inner text-start">
													<div class="shadow-wrapper-box"></div>
													<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/ico/checkbox.svg" />
												</div>
												<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/max.svg" class="qize-feedback-icons" />
												<h6 class="quiz-section-h3 mb-0">Отправить в&nbsp;Мах</h6>
											</div>
										</label>
									</div>
									<div class="col-12 col-md-6 col-lg-4 mb-3">
										<label class="option_item" for="answer-final-4">
											<div class="d-flex quiz-chek gap-2 align-items-center">
												<input type="checkbox" id="answer-final-4" name="answer-final-4" class="checkbox" value="Отправить в Вконтакте" />
												<div class="option_inner text-start">
													<div class="shadow-wrapper-box"></div>
													<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/ico/checkbox.svg" />
												</div>
												<img src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/ico/vk-icons.svg" class="qize-feedback-icons" />
												<h6 class="quiz-section-h3 mb-0">Отправить в&nbsp;Вконтакте</h6>
											</div>
										</label>
									</div>
									<div class="col-12 col-md-6 col-lg-4 mb-3">
										<label class="option_item" for="answer-final-5">
											<div class="d-flex quiz-chek gap-2 align-items-center">
												<input type="checkbox" id="answer-final-5" name="answer-final-5" class="checkbox" value="Перезвонить" />
												<div class="option_inner text-start">
													<div class="shadow-wrapper-box"></div>
													<img loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/ico/checkbox.svg" />
												</div>
												<img src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/ico/messengers-icons.svg" class="qize-feedback-icons" />
												<h6 class="quiz-section-h3 mb-0">Перезвонить</h6>
											</div>
										</label>
									</div>
								</div>

								<div class="row">
									<div class="col-12 col-md-6 col-xl-4 mt-md-4">
										<label for="feedback-phone" class="mb-1 d-none">Ваш телефон <span class="form__required">*</span></label>
										<input type="text" class="form-control telMask" id="feedback-phone" name="form-phone" placeholder="Ваш телефон" inputmode="text" />
									</div>
									<div class="col-12 col-md-6 col-xl-4 mt-4">
										<label for="feedback-name" class="mb-1 d-none">Как Вас зовут? <span class="form__required">*</span></label>
										<input type="text" class="form-control" id="feedback-name" name="form-name" placeholder="Как Вас зовут" required />
									</div>
								</div>
							</div>

							<div class="row align-items-center mt-5 mt-sm-4 g-2">
								<div class="col-12 col-sm">
									<div class="d-flex align-items-center gap-3">
										<div class="progress-title flex-shrink-0">Готово:</div>
										<div class="progress flex-grow-1" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100">
											<div class="progress-bar" style="width: 100%">100%</div>
										</div>
									</div>
								</div>
								<div class="col-12 col-sm-auto d-flex gap-2">
									<button type="button" class="btn btn-back flex-shrink-0" data-prev="question-7-kitchen">
										<svg width="12" height="5" viewBox="0 0 12 5" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M2.15961 4.22398C1.82894 3.82932 1.48228 3.48798 1.11961 3.19998C0.76761 2.90132 0.394276 2.65598 -0.00039053 2.46398V1.77598C0.788943 1.37065 1.50894 0.778651 2.15961 -1.62125e-05H3.39161C3.27428 0.309317 3.13561 0.602651 2.97561 0.879984C2.82628 1.14665 2.66628 1.40265 2.49561 1.64798V2.59198C2.66628 2.81598 2.82628 3.06665 2.97561 3.34398C3.13561 3.61065 3.27428 3.90398 3.39161 4.22398H2.15961ZM2.39961 2.76798L2.41561 1.45598H11.1996V2.76798H2.39961Z" fill="#D9D9D9" />
										</svg>
									</button>
									<button type="submit" class="btn btn-corporate-color-1 flex-grow-1">Отправить</button>
								</div>
							</div>

							<div class="row mt-3">
								<div class="col-12">
									<div class="form-check form__privacy-policy-check">
										<label class="form-check-label" for="feedback-privacy-policy">
											<input class="form-check-input" type="checkbox" value="" id="feedback-privacy-policy" checked required />
											Оставляя заявку, вы даете свое
											<a class="text-decoration-none" href="<?php echo get_stylesheet_directory_uri(); ?>/docs/Consent-to-the-processing-of-personal-data.pdf" target="_blank">согласие на обработку персональных данных</a> в соответствие с
											<a class="text-decoration-none" href="<?php echo get_stylesheet_directory_uri(); ?>/docs/Privacy-Policy.pdf" target="_blank">политикой конфиденциальности</a>
										</label>
									</div>
								</div>
							</div>

							<input type="hidden" id="form-question-1-kitchen" name="form-question-1-kitchen" />
							<input type="hidden" id="form-answer-2-kitchen-1" name="form-answer-2-kitchen-1" />
							<input type="hidden" id="form-answer-2-kitchen-2" name="form-answer-2-kitchen-2" />
							<input type="hidden" id="form-answer-2-kitchen-3" name="form-answer-2-kitchen-3" />
							<input type="hidden" id="form-kitchen-size" name="form-kitchen-size" />
							<input type="hidden" id="form-question-4-kitchen" name="form-question-4-kitchen" />
							<input type="hidden" id="form-question-5-kitchen" name="form-question-5-kitchen" />
							<input type="hidden" id="form-question-6-kitchen" name="form-question-6-kitchen" />
							<input type="hidden" id="form-question-7-kitchen" name="form-question-7-kitchen" />
							<input type="hidden" id="form-answer-final-1" name="form-answer-final-1" />
							<input type="hidden" id="form-answer-final-2" name="form-answer-final-2" />
							<input type="hidden" id="form-answer-final-3" name="form-answer-final-3" />
							<input type="hidden" id="form-answer-final-4" name="form-answer-final-4" />
							<input type="hidden" id="form-answer-final-5" name="form-answer-final-5" />
						</form>
					</div>
					<!-- /ФИНАЛЬНЫЙ ЭКРАН -->


				</div>
				<!-- /col-xl-8 -->


				<!-- 1 пустая колонка -->
				<div class="col-xl-1 d-none d-xl-block"></div>


				<!-- col-xl-3 — директор -->
				<div class="col-12 col-xl-3">
					<div class="pt-5 pt-xl-0 text-center text-xl-start">
						<div class="title">
							<h5 class="quiz-section-h3 quiz-section-h3-title">Нужна консультация?</h5>
							<span class="quiz-section-h3-subtitle">Отвечу на все вопросы</span>
						</div>
						<div class="img-fluid mb-2 w-100 img-director mt-3">
							<img alt="Директор производства мебели Декор-Север в рабочей рубашке в цеху" loading="lazy" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/img/director-img.jpg" />
						</div>
						<div class="job">
							<h5 class="quiz-section-h3 quiz-section-h3-title">Евгений</h5>
							<span class="quiz-section-h3-subtitle">Начальник производства</span>
						</div>
						<div class="d-flex flex-column align-items-center align-items-xl-start">
							<a href="tel:+74955420215" class="d-flex align-items-center tel">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/ico/mobile-phone-ico.svg" />
								<span>8 (495) 542-02-15</span>
							</a>
							<a href="tel:+79255420215" class="d-flex align-items-center tel">
								<img src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/ico/mobile-phone-ico.svg" />
								<span>8 (925) 542-02-15</span>
							</a>
							<div class="social">
								<a href="https://t.me/+79361385058" target="_blank">
									<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/telegram-ico.svg" class="ico-button ps-0 pe-2" />
								</a>
								<a href="https://api.whatsapp.com/send/?phone=79361385058&text&type=phone_number&app_absent=1" target="_blank">
									<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/whatsapp-ico.svg" class="ico-button pe-2" />
								</a>
								<a href="https://max.ru/u/f9LHodD0cOIaPC-JT3CO_gR8lX_0r8w8ZdryldFEBqfWiLtrMWwQNmVViZk" target="_blank">
									<img src="<?php echo get_stylesheet_directory_uri(); ?>/img/ico/max.svg" />
								</a>
							</div>
						</div>
					</div>
				</div>
				<!-- /col-xl-3 -->


			</div>
			<!-- /row -->
		</div>
		<!-- /quiz-question-container -->

	</div>
	<!-- /container -->
</section>

<script type="module" src="<?php echo get_stylesheet_directory_uri(); ?>/template-parts/quiz/kitchen/quiz-kitchen.min.js?ver=<?php echo filemtime( get_stylesheet_directory() . '/template-parts/quiz/kitchen/quiz-kitchen.min.js' ); ?>"></script>