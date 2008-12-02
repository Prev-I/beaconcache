#include "main.h"
enum MenuLevel {
     setup,
     home,
     exec
};
class Menu {
      public:
             MenuLevel level;
             Menu(MenuLevel StartCat);
             ~Menu();
             bool SetupCompleted;
             void Welcome(Menu *sub);
             void text(string line, int tabs, int newline);
             void MainSwitchPanel(Menu *sub);
             void MainMenuPanel(Menu *sub);
             void MainSetupPanel(Menu *sub);
             void MainExecPanel(Menu *sub);
             void ErrorQuit(Menu *sub);
             void InputLine(Menu *sub);
             void HangTime(int WaitTime);
            // int ConvertNumber(string Input);
            // int NumberLine();
      private:
              string LastCommand;
};
